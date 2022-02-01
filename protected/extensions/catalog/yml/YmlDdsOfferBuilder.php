<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 16:37)
 */

namespace argilla\catalog\yml;


use argilla\catalog\yml\entity\Product;
use argilla\catalog\yml\entity\Recommend;
use XMLWriter;
use CUrlManager;

class YmlDdsOfferBuilder extends YmlOfferBuilder
{
  public function url($generateUtm = false)
  {
    $params = [
      'url' => $this->model->url,
    ];
    
    $url = $this->urlManager->createUrl('product/one', $params);
    
    $this->xml->writeElement('url', $url);
    
    return $this;
  }
  
  public function weight()
  {
    if( !empty($this->model->weight) )
      $this->xml->writeElement('weight', $this->model->weight);
    
    return $this;
  }
  
  public function dimensions()
  {
    if( !empty($this->model->dimensions) )
      $this->xml->writeElement('dimensions', $this->model->dimensions);
    
    return $this;
  }
  
  public function count()
  {
    if( !empty($this->model->count) )
      $this->xml->writeElement('count', $this->model->count);
    
    return $this;
  }
  
  public function pickup()
  {
    $this->xml->writeElement('pickup', 'true');
    
    return $this;
  }
  
  public function price()
  {
    $price = ceil((floatval($this->model->price->amount) * floatval($this->model->value_in_pack)));
    
    $this->xml->writeElement('price', $price);
    
    return $this;
  }
  
  public function params()
  {
    if( !empty($this->model->params) )
    {
      foreach($this->model->params as $name => $param)
      {
        $this->xml->startElement('param');
        $this->xml->writeAttribute('name', $name);
        $this->xml->writeRaw(implode(', ', $param));
        $this->xml->endElement();
      }
    }
    
    return $this;
  }
  
}