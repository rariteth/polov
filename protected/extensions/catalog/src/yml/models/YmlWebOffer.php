<?php


namespace argilla\catalog\yml\models;

use argilla\catalog\yml\activeRecord\Offer;
use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\Product;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\CountryValidator;
use CUrlManager;

/**
 * Class YmlWebOffer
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
class YmlWebOffer extends YmlOffer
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
  
  // public function getDelivery(): string
  // {
  //   return 'true';
  // }
  
  // public function getPickup(): string
  // {
  //   return 'true';
  // }
  
  // public function getStore(): string
  // {
  //   return 'false';
  // }
  
  
  /**
   * @return ProductParam[]|OfferParam[]
   */
  public function getParameters(): array
  {
    return $this->product->getParameters();
  }

  public function getDescription(): ?string
  {
    // remove not utf symbols
    return !empty($this->product->content) ? strip_tags(preg_replace('/[\x00-\x1F\x7F]/', '', $this->product->content ), '<p><ul><li><strong><h2><span>'): null;
  }

  public function getPictures()
  {
    $imgXml = [];
    $imgOther = [];

    foreach($this->product->images as $image)
    {
      if( $image->xml != 0 )
        $imgXml[] = $this->urlManager->createUrl('f/product/'.$image->name);
      else
        $imgOther[] = $this->urlManager->createUrl('f/product/'.$image->name);
    }
    
    return array_slice(array_merge($imgXml, $imgOther), 0, 20);
  }
  
}