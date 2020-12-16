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
      ->write('g:availability', $item->available)
      ->write('g:price', $item->price.' RUB')
      ->write('g:brand', $item->vendor)
      ->write('g:gtin', $item->gtin)
     //->write('g:mpn', $item->mpn)
      ->write('g:identifier_exists', !empty($item->gtin)  ? null : 'false')
      ->write('g:product_type', $item->productType);
    
    if( $item->group_id )
      $this->write('g:item_group_id', $item->group_id);
  
    $colors = [];
    $sizes = [];
    
    array_map(function ($parameter)use (&$colors, &$sizes) {
      
      if( !empty($parameter->variant_id) )
      {
        $value = !empty($parameter->variant->yml_value) ? $parameter->variant->yml_value : $parameter->variant->name;
      }
      else
      {
        $value = $parameter->value;
      }
      
      $name = !empty($parameter->name->yandex_yml_name) ? $parameter->name->yandex_yml_name : $parameter->name->name;
      
      if( in_array($parameter->name->id, [202, 204, 209, 227, 238, 206, 257]) )
        $sizes[] = $value;
      
      if( $parameter->name->id == \ProductParameterName::COLOR_ID )
        $colors[] = $value;
      
    }, $item->getParameters());
  
    if( !empty($sizes) && count($sizes) <= 3 )
      $this->write('g:size', implode('/', $sizes));
    
    if( !empty($colors) )
      $this->write('g:color', implode('/', $colors));
    
    $this->xml->endElement();
  }
  
}