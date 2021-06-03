<?php


namespace argilla\catalog\yml\models;


use argilla\catalog\yml\activeRecord\Offer;
use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\Product;
use argilla\catalog\yml\activeRecord\ProductParam;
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
 * @property-read string|null $vendor
 * @property-read string|null $vendorCode
 * @property-read string|null $description
 */
class GoogleItem extends YmlOffer
{
  public function getAvailable(): string
  {
    $dump = !empty($this->offer->dump) ? $this->offer->dump : $this->product->dump;
    
    switch($dump)
    {
      case 8:
        $available = 'preorder';
        break;
      case 9:
      case 10:
        $available = 'in stock';
        break;
      default :
        $available = 'out of stock';
    }
    
    return $available;
  }
  
  public function getCategories(): array
  {
    $data = [];
    
    if( $this->product->partition )
      $data[] = $this->product->partition->name;
    if( $this->product->section )
      $data[] = $this->product->section->name;
    if( $this->product->type )
      $data[] = $this->product->type->name;
    
    return $data;
  }
  
  public function getGtin(): ?string
  {
    $gtin = !empty($this->offer->gtin) ? $this->offer->gtin : $this->product->gtin;
    
    return !empty($gtin) ? $gtin : null;
  }
  
  public function getMpn(): ?string
  {
    $articul = $this->isOffer() ? $this->offer->articul : $this->product->articul;
    
    return $articul ? $articul : $this->product->articul;
  }
  
  public function getProductType(): ?string
  {
    return implode(' > ', $this->getCategories());
  }
  
  public function getPicture(): ?string
  {
    $images = $this->getImages();
    
    return reset($images);
  }
  
  public function getAdditionalImageLink(): ?array
  {
    $images = array_slice($this->getImages(), 1,2);
    
    return $images;
  }
  
}