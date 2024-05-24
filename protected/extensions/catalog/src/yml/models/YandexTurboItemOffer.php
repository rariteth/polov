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
class YandexTurboItemOffer extends YmlOffer
{
  public function getMenu(): array
  {
    $data = [];
    
    if( $this->product->partition )
      $data[] = ['name' => $this->product->partition->name, 'url' => $this->product->partition->url];
    if( $this->product->section )
      $data[] = ['name' => $this->product->section->name, 'url' => $this->product->section->url];
    if( $this->product->type )
      $data[] = ['name' => $this->product->type->name, 'url' => $this->product->type->url];
    
    return $data;
  }
  
  public function getPicture(): ?string
  {
    $images = $this->getImages();
    
    return reset($images);
  }

  public function getDescription(): ?string
  {
    // remove not utf symbols
    return !empty($this->product->content) ? preg_replace("/[\x00-\x1F\x7F]/","", $this->product->content): '';
  }
  
  public function getAdditionalImageLink(): ?array
  {
    $images = array_slice($this->getImages(), 1, 10);
    
    return $images;
  }

  public function getParameters(): array
  {
    return $this->product->getParameters();
  }

  public function getModifyDate(): ?string
  {
    return !empty($this->product->last_modified) ? $this->product->last_modified: '';
  }
}