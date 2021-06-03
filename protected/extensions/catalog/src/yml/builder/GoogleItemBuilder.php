<?php


namespace argilla\catalog\yml\builder;


use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\models\YmlOffer;
use CUrlManager;
use XMLWriter;

class GoogleItemBuilder extends YmlOfferBuilder
{
  public function writeOffer(YmlOffer $item)
  {
    $this->xml->startElement('item');
    
    $this
      ->write('g:id', $item->id)
      ->write('g:title', $item->name)
      ->write('g:description', $item->description)
      ->write('g:link', $item->url)
      ->write('g:image_link', $item->picture)
      ->writeAdditionalImags($item->additionalImageLink)
      ->write('g:availability', $item->available)
      ->write('g:price', $item->price.' RUB')
      ->write('g:brand', $item->vendor)
      //->write('g:gtin', $item->gtin)
      ->write('g:mpn', $item->mpn)
      //->write('g:identifier_exists', !empty($item->gtin)  ? null : 'false')
      ->write('g:product_type', $item->productType);
    
    if( $item->group_id )
      $this->write('g:item_group_id', $item->group_id);
    
    
    $this->xml->endElement();
  }
  
  
  protected function writeAdditionalImags($images)
  {
    foreach($images as $image)
      $this->write('g:additional_image_link', $image);
    
    return $this;
  }
}