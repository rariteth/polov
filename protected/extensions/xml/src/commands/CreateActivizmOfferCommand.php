<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateActivizmOfferCommand extends BaseCreateOfferCommand
{
  protected $data;

  protected $assignments;

  protected $images;

  protected $remainders;

  protected $parameters;

  protected $offers;

  protected $offerParams;

  /**
   * CreateActivizmOfferCommand constructor.
   *
   * @param $data
   * @param $assignments
   * @param $images
   * @param $remainders
   * @param $parameters
   * @param $offers
   * @param $offerParams
   */
  public function __construct($data, $assignments, $images, $remainders, $parameters, $offers, $offerParams)
  {
    $this->data        = $data;
    $this->assignments = $assignments;
    $this->images      = $images;
    $this->remainders  = $remainders;
    $this->parameters  = $parameters;
    $this->offers      = $offers;
    $this->offerParams = $offerParams;
  }


  public static function createProduct($product, $storage)
  {
    $assignments = Arr::getValue($storage, ['assignments', $product['id']]);
    $assignments = array_shift($assignments);

    $images = Arr::getValue($storage, ['images', $product['id']]);
    $images = empty($images) ? [] : array_shift($images);

    $offers = Arr::getValue($storage, ['offers', $product['id']]);
    $offers = empty($offers) ? [] : $offers;
    $offerParams = array_filter($storage['offerParameters'], function($key) use ($offers){
      return array_key_exists($key, $offers);
    }, ARRAY_FILTER_USE_KEY);

    $parameters = Arr::getValue($storage, ['parameters', $product['id']]);
    $parameters = empty($parameters) ? [] : $parameters;

    $remainders = Arr::getValue($storage, ['remainders', $product['id']]);

    $command = new static($product, $assignments, $images, $remainders, $parameters, $offers, $offerParams);
    $element = new BaseOfferXmlElement();
    $element->setAttribute('id', $command->getId());
    $element->setAttribute('available', $command->getAvailable());

    $element->setProperty('name', $command->getName());

    $element->setProperty('variantList', $command->getVariantList());

    return $element;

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

      //Ищем размер варианта в параметрах варианта
      $offerParams = Arr::get($this->offerParams, $offer['id'], []);
      $sizes = array_filter($offerParams, function($key){
        return in_array($key, [SportivHelper::PARAM_OFFER_SIZE_UNIVERSAL, SportivHelper::PARAM_OFFER_SIZE_MANUFACTURER]);
      }, ARRAY_FILTER_USE_KEY);
    }
  }
}