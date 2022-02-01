<?php


namespace argilla\catalog\yml\models;


use argilla\catalog\yml\activeRecord\Offer;
use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\Product;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\CountryValidator;
use CUrlManager;

/**
 * Class YmlOffer
 * @package argilla\catalog\yml\models
 * @property-read integer $id
 * @property-read string $available
 * @property-read integer|null $group_id
 * @property-read string $url
 * @property-read float|null $price
 * @property-read float|null $oldprice
 * @property-read string $currencyId
 * @property-read string $categoryId
 * @property-read string|null $picture
 * @property-read string $name
 * @property-read string|null $typeName
 * @property-read string|null $vendor
 * @property-read string|null $vendorCode
 * @property-read string|null $description
 */
class YmlDbsOffer extends YmlOffer
{
  public function getUrl(): string
  {
    $urlParameters = [
      'url' => $this->product->url,
    ];
    
    if( $this->isOffer() )
      $urlParameters['offer'] = $this->offer->id;
    
    return $this->urlManager->createUrl('product/one', $urlParameters);
  }
  
  public function getDelivery(): string
  {
    return 'true';
  }
  
  public function getPickup(): string
  {
    return 'true';
  }
  
  public function getStore(): string
  {
    return 'false';
  }
  
  public function getWeight()
  {
    return !empty($this->product->weight) ? $this->product->weight : null;
  }
  
  public function getDimensions()
  {
    return !empty($this->product->dimensions) ? $this->product->dimensions : null;
  }
  
  public function getCount(): string
  {
    return $this->isOffer() ? $this->offer->availability_count : 0;
  }
  
  /**
   * @return ProductParam[]|OfferParam[]
   */
  public function getParameters(): array
  {
    return $this->product->getParameters([74, 66, 68, 98, 69, 79, 65]);
  }
  
}