<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateActivizmOfferCommand extends BaseCreateOfferCommand
{
  protected $data;

  protected $assignments;

  protected $images;

  protected $offers;

  protected $remainders;

  protected $offerParameters;

  protected $parameters;

  public function __construct($data, $assignments, $images, $offers, $remainders, $offerParameters, $parameters)
  {
    $this->data = $data;
    $this->assignments = reset($assignments);
    $this->images = reset($images);
    $this->offers = $offers;
    $this->remainders = $remainders;
    $this->offerParameters = $offerParameters;
    $this->parameters = $parameters;
  }

  public static function createProduct($product, $storage)
  {
    $product['name'] = empty($product['name_site']) ? $product['name'] : $product['name_site'];

    $assignments = Arr::getValue($storage, ['assignments', $product['id']], []);
    $images = Arr::getValue($storage, ['images', $product['id']], []);
    $offers = Arr::getValue($storage, ['offers', $product['id']], []);
    $remainders = Arr::getValue($storage, ['remainders', $product['id']], []);
    $offerParameters = Arr::getValue($storage, 'offerParameters', []);
    $parameters = Arr::getValue($storage, ['parameters', $product['id']], []);

    $command = new static($product, $assignments, $images, $offers, $remainders, $offerParameters, $parameters);
    $element = new BaseOfferXmlElement();
    $element->setAttribute('id', $command->getId());
    $element->setAttribute('available', $command->getAvailable());
    $element->setProperty('url', $command->getUrl());
    $element->setProperty('price', $command->getPrice());
    $element->setProperty('oldprice', $command->getOldPrice());
    $element->setProperty('currencyId', $command->getCurrencyId());
    $element->setProperty('categoryId', $command->getCategoryId());
    $element->setProperty('market_category', $command->getMarketCategory());
    $element->setProperty('picture', $command->getPicture());
    $element->setProperty('pickup', $command->getPickup());
    $element->setProperty('local_delivery_cost', $command->getDeliveryOptions());
    $element->setProperty('name', $command->getName());
    $element->setProperty('vendor', $command->getVendor());
    $element->setProperty('vendorCode', $command->getVendorCode());
    $element->setProperty('description', $command->getDescription());
    $element->setProperty('sales_notes', $command->getSalesNotes());
    $element->setProperty('manufacturer_warranty', $command->getManufacturerWarranty());
    $element->setProperty('country_of_origin', $command->getCountryOfOrigin());

    $element->setProperty('variantList', $command->getVariantList());

    return $element;
  }

  public function getDeliveryOptions()
  {
    if($this->assignments['partition_id'] == SportivHelper::PARTITION_ID_FITNESS)
      return 400;

    return (int) $this->get('price') > 10000 ? false : 400;
  }

  protected function getVariantList()
  {
    $variants = [];
    foreach($this->offers as $offer)
    {
      //Ищем цвет для варианта в параметрах для продукта
      $colors = array_filter($this->parameters, function($key){
        return in_array($key, SportivHelper::PARAM_LIST_PRODUCT_COLORS);
      }, ARRAY_FILTER_USE_KEY);
      $colors = empty($colors) ? [] : reset($colors);

      //Ищем размер варианта в параметрах варианта
      $sizes = Arr::get($this->offerParameters, $offer['id'], []);
      $sizes = array_filter($sizes, function($key){
        return in_array($key, [SportivHelper::PARAM_OFFER_SIZE_UNIVERSAL]);
      }, ARRAY_FILTER_USE_KEY);
      $sizes = empty($sizes) ? [] : reset($sizes);

      if(empty($colors) && empty($sizes))
        continue;

      $variants[] = $this->getVariant($offer['id'], $this->assignments['type_id'], reset($colors), reset($sizes));
    }
    return empty($variants) ? false : $variants;
  }

  protected function getVariant($id, $type, $color, $size = null)
  {
    $variant = new ActivizmVariant($id, $type, $color, $size);
    $values = [];

    if(!empty($variant->getColor()))
      $values[] = XmlElement::create('color', $variant->getColor());

    if(!empty($variant->getSize()))
      $values[] = XmlElement::create('Resize', $variant->getSize(), ['category' => $variant->getCategory(), 'system' => $variant->getSystem()]);

    $values[] = new XmlElement('offerId', $variant->getId());

    return XmlElement::create('variant', $values, ['type' => $variant->getType()]);
  }
}