<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateDochkiOfferCommand extends BaseCreateOfferCommand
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
    $element->setProperty('description', $command->getDescription());
    $element->setProperty('country_of_origin', $command->getCountryOfOrigin());

    foreach($command->getOfferSizeManufacturer() as $size)
      $element->setProperty('param', $size['value'], ['name' => $size['param_name']]);

    foreach($command->getParamColors() as $color)
      $element->setProperty('param', $color['value'], ['name' => 'Цвет']);

    return $element;
  }

  // Товары со складов сторонние поставщики - недоступны.
  public function getAvailable()
  {
    $id = (int)$this->getId();
    $available = parent::getAvailable();
    $remainders = isset($this->remainders[$id]) ? $this->remainders[$id] : null;
    if(!$remainders || !$available)
      return 'false';

    $inMainStorage = array_filter($remainders, function($remainder){
      return SportivHelper::isMainWarehouse($remainder['warehouse_id']) && $remainder['amount'] > 0;
    });

    return empty($inMainStorage) ? 'false' : 'true';
  }


}