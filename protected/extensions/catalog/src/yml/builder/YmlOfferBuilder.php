<?php


namespace argilla\catalog\yml\builder;


use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\models\YmlOffer;
use CUrlManager;
use XMLWriter;

class YmlOfferBuilder extends \CComponent
{
  /** @var XMLWriter */
  public $xml;
  
  /**
   * @var CUrlManager
   */
  public $urlManager;
  
  /**
   * @var string Полный путь к временному файлу в который будут записаны элементы <offers />.
   * Если не задано явно, будет создан файл по умолчанию f/xml/{$this->fileName}.offers.xml
   */
  public $exclusionFiels = [];
  
  public function writeOffer(YmlOffer $offer)
  {
    $this->xml->startElement('offer');
    
    $this->xml->writeAttribute('id', $offer->id);
    
    if( !in_array('available', $this->exclusionFiels) )
      $this->xml->writeAttribute('available', $offer->available);
    
    if( $offer->group_id )
    {
      //$this->xml->writeAttribute('group_id', $offer->group_id);
    }

    $dataFelds = ['url', 'price', 'oldprice', 'currencyId', 'categoryId', 'sales_notes', 'picture', 'name', 'vendor', 'vendorCode', 'description'];
    
    foreach($dataFelds as $feld)
    {
      if( in_array($feld, $this->exclusionFiels) )
        continue;

      if( !empty($offer->{$feld}) )
        if($feld == 'picture'){
          $images = $offer->images;
          foreach($images as $image){
            $this->write($feld , $image);
          }
        }
      else
        $this->write($feld , $offer->{$feld});
    }
    
    //$this->write('manufacturer_warranty', 'true');
    
/*    $typeName = $offer->typeName;
    if( $typeName )
    {
      $this->xml->startElement('param');
      $this->xml->writeAttribute('name', 'Тип');
      $this->xml->text($typeName);
      $this->xml->endElement();
    }
    */
    array_map(function ($parameter) {
      // @var ProductParam|OfferParam $parameter

      if( !empty($parameter->variant_id) )
      {
        $value = !empty($parameter->variant->yml_value) ? $parameter->variant->yml_value : $parameter->variant->name;
      }
      else
      {
        $value = $parameter->value;
      }
      
      $name = !empty($parameter->name->yandex_yml_name) ? $parameter->name->yandex_yml_name : $parameter->name->name;
      
      $this->xml->startElement('param');
      $this->xml->writeAttribute('name', $name);
      if( !empty($parameter->variant->yml_unit) )
        $this->xml->writeAttribute('unit', $parameter->variant->yml_unit);
      $this->xml->text($value);
      $this->xml->endElement();
    }, $offer->getParameters());
    
    $this->xml->endElement();
  }
  
  protected function write($element, $content)
  {
    if( $content!==null )
    {
      $this->xml->writeElement($element, $content);
    }
    
    return $this;
  }
}