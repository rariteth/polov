<?php


namespace argilla\catalog\yml\builder;


use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\models\YmlOffer;
use CUrlManager;
use XMLWriter;

class YmlDbsOfferBuilder extends YmlOfferBuilder
{

  
  public function writeOffer(YmlOffer $offer)
  {
    $this->xml->startElement('offer');
    
    $this->xml->writeAttribute('id', $offer->id);
    
    if( !in_array('available', $this->exclusionFiels) )
      $this->xml->writeAttribute('available', $offer->available);
    
    if( $offer->group_id )
    {
      $this->xml->writeAttribute('group_id', $offer->group_id);
    }


    $dataFelds = ['url', 'price', 'oldprice', 'currencyId', 'categoryId', 'picture', 'name', 'vendor', 'vendorCode', 'country_of_origin', 'description', 'delivery', 'pickup', 'store', 'weight', 'dimensions', 'count', 'param'];
    
    foreach($dataFelds as $feld)
    {
      if( in_array($feld, $this->exclusionFiels) )
        continue;

      if( isset($offer->{$feld}) AND $offer->{$feld} !== null )
        $this->write($feld, $offer->{$feld});
    }
    
    foreach( $offer->getParameters() as $name => $values ){
      $this->xml->startElement('param');
      $this->xml->writeAttribute('name', $name);
      $this->xml->text(implode(', ', $values));
      $this->xml->endElement();
    }
    
    $this->xml->endElement();
  }
  
}