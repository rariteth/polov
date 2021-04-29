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
class YadverOffer extends YmlOffer
{
  private $seller;
  
  public function getSeller()
  {
    return $this->seller;
  }
  
  public function setSeller($seller)
  {
    $this->seller = $seller;
  }
  
  public function getCondition()
  {
    return 'new';
  }
  
  public function getTitle()
  {
    return !empty($this->product->yandex_name) ? $this->product->yandex_name : trim(strip_tags($this->product->name));
  }
  
  public function getCategory()
  {
    $categoryDefault = 'Напольные покрытия';
    
    $dataLinckSections = [
      2 => 'Ламинат',
      6 => 'Ламинат',
      23 => 'Массивная доска',
      1 => 'Плитка ПВХ',
      7 => 'Подложка',
      8 => 'Пробковый пол',
    ];
    
    return ($this->product->section && isset($dataLinckSections[$this->product->section->id])) ? $dataLinckSections[$this->product->section->id] : $categoryDefault;
  }
  
  public function getDescription(): ?string
  {
    return !empty($this->product->content) ? '<![CDATA['.strip_tags($this->product->content, '<p><ul><li><h2><h3><h4>').']]>' : null;
  }
  
  public function getImages()
  {
    $images = [];
  
    $imgXml = [];
    $imgOther = [];
    
    foreach($this->product->images as $image)
    {
    
/*      if( $image->xml != 0 )
        $imgXml[] = $this->urlManager->createUrl('f/product/'.$image->name);
      else*/
        $imgOther[] = $this->urlManager->createUrl('f/product/'.$image->name);
    }
    
    return !empty($imgXml) ? $imgXml : $imgOther;
  }
}