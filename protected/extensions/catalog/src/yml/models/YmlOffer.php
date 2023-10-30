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
class YmlOffer extends \CComponent
{
  /** @var Offer */
  public $offer;
  
  /** @var Offer|Product */
  public $product;
  
  /** @var CUrlManager */
  public $urlManager;
  
  /**
   * YmlOffer constructor.
   *
   * @param Offer|Product $record
   * @param CUrlManager $urlManager
   */
  public function __construct($record, CUrlManager $urlManager)
  {
    if( $record instanceof Offer )
    {
      $this->offer = $record;
      $this->product = $this->offer->product;
    }
    else
    {
      $this->offer = new Offer();
      $this->product = $record;
    }
    
    $this->urlManager = $urlManager;
  }
  
  public function getId(): int
  {
    return sprintf("1%'.08d%'.08d", $this->product->id, $this->offer->id);
  }
  
  public function getRealProductId(): int
  {
    return $this->product->id;
  }
  
  public function getAvailable(): string
  {
    $element = $this->isOffer() ? $this->offer : $this->product;
    
    return in_array($element->dump, [9, 10]) ? 'true' : 'false';
  }
  
  public function getGroup_id(): ?int
  {
    return sprintf("1%'.08d%'.08d", $this->product->id, null);
  }
  
  public function getUrl(): string
  {
    $urlParameters = [
      'url' => $this->product->url,
      //'ref' => 'yml'
    ];
    
    $url = $this->urlManager->createUrl('product/one', $urlParameters);
    
    if( $this->isOffer() && $this->getCountOffers() > 1 )
      return  $url.'offer-'.$this->offer->id.'/';   //$urlParameters['offer'] = $this->offer->id;
    
    return  $url;    // $this->urlManager->createUrl('product/one', $urlParameters);
  }
  
  public function getPrice(): ?float
  {
    $price = !empty($this->offer->price) ? $this->offer->price : $this->product->price;
    
    return round(floatval($price));
  }
  
  public function getOldprice()
  {
    $price = $this->price;
    $oldPrice = !empty($this->offer->price_old) ? $this->offer->price_old : $this->product->price_old;
    $oldPrice = ($oldPrice > $price) && ($price / $oldPrice < 0.955) ? $oldPrice : null;
    
    return !empty(($oldPrice = (round(floatval($oldPrice))))) ? $oldPrice :  null ;
  }
  
  public function getCurrencyId(): string
  {
    return 'RUR';
  }
  
  public function getsales_notes()
  {
    return !empty($this->product->xml_sales_notes) ? $this->product->xml_sales_notes : null;
  }
  
  public function getcountry_of_origin()
  {
    if( empty($this->product->category) )
      return '';
    
    return CountryValidator::getInstance()->validate($this->product->category->country) ? $this->product->category->country : null;
  }
  
  public function getCategoryId(): int
  {
    return sprintf("1%'.03d%'.03d%'.03d",
      $this->product->partition->id ?? null,
      $this->product->section->id ?? null,
      $this->product->type->id ?? null
    );
  }
  
  public function getPartitionId(): int
  {
    return sprintf("1%'.03d%'.03d%'.03d",
      $this->product->partition->id ?? null,
      null,
      null
    );
  }
  
  public function getSectionId(): int
  {
    return sprintf("1%'.03d%'.03d%'.03d",
      $this->product->partition->id ?? null,
      $this->product->section->id ?? null,
      null
    );
  }
  
  public function getTypeName(): string
  {
    $ret = '';
    if( isset($this->product->type->name) && !empty($this->product->type->name) )
      $ret = $this->product->type->name;
    
    return $ret;
  }
  
  public function getPicture(): ?string
  {
    if( $this->product->imageXml )
    {
      return $this->urlManager->createUrl('f/product/'.$this->product->imageXml->name);
    }
    
    
    if( $this->product->image )
    {
      return $this->urlManager->createUrl('f/product/'.$this->product->image->name);
    }
    
    return null;
  }
  
  public function getName(): string
  {
    /*if( !empty($this->offer) )
      $name = !empty($this->offer->yandex_name) ? $this->offer->yandex_name : $this->offer->name;
    else
      $name = !empty($this->product->yandex_name) ? $this->product->yandex_name : trim(strip_tags($this->product->name));*/
    $name = trim(strip_tags($this->product->name));
    
    return trim(strip_tags($name));
  }
  
  public function getVendor(): ?string
  {
    return $this->product->category->name ?? null;
  }
  
  public function getVendorCode(): ?string
  {
    if(!$this->getVendor()) return null;
    
    $articul = $this->isOffer() ? $this->offer->articul : $this->product->articul;
  
    $articul = $articul ? $articul : $this->product->articul;
    
    return !empty($articul) ? $articul : null;
  }
  
  public function getDescription(): ?string
  {
    //return !empty($this->product->content) ? '<![CDATA['.$this->product->content.']]>' : null;
    return !empty($this->product->content) ? strip_tags($this->product->content) : null;
  }
  
  /**
   * @return ProductParam[]|OfferParam[]
   */
  public function getParameters(): array
  {
    if( $this->isOffer() )
      return $this->offer->params;
    else
      return $this->product->params;
  }
  
  public function isOffer()
  {
    return !empty($this->offer->id);
  }
  
  public function getCountOffers(){
    
    return !empty($this->product->offers) ? count($this->product->offers): 0;
    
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