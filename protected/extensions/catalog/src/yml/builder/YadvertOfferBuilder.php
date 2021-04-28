<?php


namespace argilla\catalog\yml\builder;


use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\models\YmlOffer;
use CUrlManager;
use XMLWriter;

class YadvertOfferBuilder extends YmlOfferBuilder
{
  public $exclusionFiels = [];
  
  public function writeOffer(YmlOffer $offer)
  {
    $this->xml->startElement('offer');
    
    $dataFelds = ['id', 'seller', 'title', 'description', 'condition', 'category', 'images', 'price'];
    
    foreach($dataFelds as $feld)
    {
      if( empty($offer->{$feld}) )
        continue;
      
      if( in_array($feld, $this->exclusionFiels) )
        continue;
      
      if( $feld == 'seller' )
        $this->writeSeller($feld, $offer->{$feld});
      else if( $feld == 'images' )
        $this->writeImages($feld, $offer->{$feld});
      else
        $this->write($feld, $offer->{$feld});
    }
    
    $this->xml->endElement();
  }
  
  protected function writeSeller($element, $content)
  {
    if( empty($content) )
      return $this;
    
    $this->xml->startElement('seller');
    
    $this->xml->startElement('contacts');
    $this->xml->writeElement('phone', $content['contacts']['phone']);
    $this->xml->writeElement('contact-method', $content['contacts']['contact-method']);
    $this->xml->endElement();
    
    $this->xml->startElement('locations');
    foreach($content['locations'] as $locations)
      foreach($locations as $field => $location)
      {
        $this->xml->startElement('location');
        $this->xml->writeElement($field, $location);
        $this->xml->endElement();
      }
    $this->xml->endElement();
    $this->xml->endElement();
    
    return $this;
  }
  
  protected function writeImages($element, $content)
  {
    if( empty($content) )
      return $this;
    
    $this->xml->startElement('images');
    
    foreach($content as $value)
      $this->xml->writeElement('image', $value);
    
    $this->xml->endElement();
    
    return $this;
  }
}