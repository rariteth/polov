<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateWikimartOfferCommand extends BaseCreateOfferCommand
{
  protected $data;

  protected $assignments;

  protected $images;

  protected $remainders;

  protected $offerParameters;

  protected $parameters;

  public function __construct($data, $assignments, $images, $remainders, $offerParameters, $parameters)
  {
    $this->data = $data;
    $this->assignments = array_shift($assignments);
    $this->images = array_shift($images);
    $this->remainders = $remainders;
    $this->offerParameters = $offerParameters;
    $this->parameters = $parameters;
  }

  public static function createOffer($offer, $product, $storage)
  {
    $data = [
      'id' => $offer['id'],
      'dump' => $offer['dump'],
      'url' => $product['url'],
      'price' => $offer['price'],
      'price_old' => $offer['price_old'],
      'name' => !empty($offer['name']) ? $offer['name'] : empty($product['name_site']) ? $product['name'] : $product['name_site'],
      'notice' => empty($offer['content']) ? $product['notice'] : $offer['content'],
      'articul' => empty($offer['articul']) ? $product['articul'] : $offer['articul'],
    ];

    $assignments = Arr::getValue($storage, ['assignments', $product['id']], []);
    $images = Arr::getValue($storage, ['images', $product['id']], []);
    $remainders = Arr::getValue($storage, ['remainders', $product['id']], []);
    $offerParameters = Arr::getValue($storage, ['offerParameters', $offer['id']], []);
    $parameters = Arr::getValue($storage, ['parameters', $product['id']], []);

    $command = new static($data, $assignments, $images, $remainders, $offerParameters, $parameters);

    $element = new BaseOfferXmlElement();
    $element->setAttribute('id', $command->getId());
    $element->setAttribute('available', $command->getAvailable());
    $element->setProperty('url', $command->getUrl(['#' => $command->getId()]));
    $element->setProperty('price', $command->getPrice());
    $element->setProperty('oldprice', $command->getOldPrice());
    $element->setProperty('currencyId', $command->getCurrencyId());
    $element->setProperty('categoryId', $command->getCategoryId());
    $element->setProperty('picture', $command->getPicture());
    $element->setProperty('local_delivery_cost', $command->getDeliveryOptions());
    $element->setProperty('name', $command->getName());
    $element->setProperty('vendor', $command->getVendor());
    $element->setProperty('vendorCode', $command->getVendorCode());
    $element->setProperty('description', $command->getDescription());
    $element->setProperty('manufacturer_warranty', $command->getManufacturerWarranty());
    $element->setProperty('country_of_origin', $command->getCountryOfOrigin());

    foreach($command->getParamColors() as $color)
      $element->setProperty('param', $color['value'], ['name' => 'Цвет']);

    foreach($command->getOfferSizeUniversal() as $size)
    {
      $units = $command->getUnits();
      $unit = isset($units[$command->assignments['type_id']]) ? $units[$command->assignments['type_id']]['unit'] : 'INT';
      $element->setProperty('param', $size['value'], ['name' => 'Размер', 'unit' => $unit]);
    }

    return $element;
  }

  public function getDeliveryOptions()
  {
    if($this->assignments['partition_id'] == SportivHelper::PARTITION_ID_FITNESS)
      return 400;

    return (int) $this->get('price') > 10000 ? false : 400;
  }

  private static $units;

  protected function getUnits()
  {
    if(static::$units === null)
    {
      $data = Yii::app()->db->createCommand()->from('{{product_unit}}')->queryAll();
      static::$units = Arr::index($data, 'type_id');
    }
    return static::$units;
  }
}