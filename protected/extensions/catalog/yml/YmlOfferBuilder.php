<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 16:37)
 */

namespace argilla\catalog\yml;


use argilla\catalog\yml\entity\Product;
use argilla\catalog\yml\entity\Recommend;
use XMLWriter;
use CUrlManager;

class YmlOfferBuilder
{
  /** @var XMLWriter */
  protected $xml;
  
  /** @var Product */
  protected $model;
  
  /** @var \CUrlManager */
  protected $urlManager;
  
  /**
   * YmlOfferBuilder constructor.
   *
   * @param XMLWriter $xml
   * @param Product $model
   * @param CUrlManager $urlManager
   */
  public function __construct(XMLWriter $xml, Product $model, CUrlManager $urlManager)
  {
    $this->xml = $xml;
    $this->model = $model;
    $this->urlManager = $urlManager;
  }
  
  public function begin()
  {
    $this->xml->startElement('offer');
    $this->xml->writeAttribute('id', $this->model->id);
    $this->xml->writeAttribute('available', $this->model->isAvailable() ? 'true' : 'false');
    
    return $this;
  }
  
  public function url($generateUtm = false)
  {
    $params = [
      'category' => $this->model->assignments->category->url,
      'collection' => $this->model->assignments->collection->url,
      'partition' => $this->model->assignments->partition->url,
      'url' => $this->model->url,
    ];
    
    if( $generateUtm )
    {
      $params = array_merge($params, [
        'utm_source' => 'market',
        'utm_medium' => 'cpc',
        'utm_campaign' => $this->model->url,
        'utm_term' => $this->model->id,
      ]);
    }
    
    $url = $this->urlManager->createUrl('product/one', $params);
    
    $this->xml->writeElement('url', $url);
    
    return $this;
  }
  
  public function price()
  {
    $this->xml->writeElement('price', $this->model->price->amount);
    
    return $this;
  }
  
  public function oldPrice()
  {
    $current = $this->model->price->amount ?? 0;
    $old = $this->model->priceOld->amount ?? 0;
    if( $old > $current && $current / $old < 0.955 )
    {
      $this->xml->writeElement('oldprice', $old);
    }
    
    return $this;
  }
  
  public function currencyId()
  {
    $this->xml->writeElement('currencyId', 'RUR');
    
    return $this;
  }
  
  public function categoryId()
  {
    $this->xml->writeElement('categoryId', $this->model->getYmlCategoryId());
    
    return $this;
  }
  
  public function marketCategory()
  {
    if( $category = $this->model->getMarketCategory() )
    {
      $this->xml->writeElement('market_category', $category);
    }
    
    return $this;
  }
  
  public function picture()
  {
    if( $image = $this->model->getImage() )
    {
      
      $imgUrl = $this->urlManager->createUrl('/f/product/'.$image->name);
      $this->xml->writeElement('picture', $imgUrl);
    }
    
    return $this;
  }
  
  public function delivery()
  {
    $this->xml->writeElement('delivery', 'true');
    
    return $this;
  }
  
  public function pickup()
  {
    $this->xml->writeElement('pickup', 'false');
    
    return $this;
  }
  
  public function store()
  {
    $this->xml->writeElement('store', 'false');
    
    return $this;
  }
  
  public function deliveryOptions()
  {
    $option = new class() {
      public $cost = 500;
      public $days = 32;
      public $orderBefore = 16;
    };
    
    if( $this->model->price->amount >= 15000 )
    {
      $option->cost = 0;
    }
    
    $this->xml->startElement('delivery-options');
    $this->xml->startElement('option');
    $this->xml->writeAttribute('cost', $option->cost);
    $this->xml->writeAttribute('days', $option->days);
    $this->xml->writeAttribute('order-before', $option->orderBefore);
    $this->xml->endElement();
    $this->xml->endElement();
    
    return $this;
  }
  
  public function name()
  {
    $this->xml->writeElement('name', $this->model->getFullName());
    
    return $this;
  }
  
  public function vendor()
  {
    $this->xml->writeElement('vendor', $this->model->assignments->category->name);
    
    return $this;
  }
  
  public function vendorCode()
  {
    $this->xml->writeElement('vendorCode', $this->model->articul);
    
    return $this;
  }
  
  public function description()
  {
    return $this;
  }
  
  public function salesNotes()
  {
    $this->xml->writeElement('sales_notes', 'Шоурум. Предоплата. Все виды оплат, в т.ч. online.');
    
    return $this;
  }
  
  public function countryOfOrigin()
  {
    if( !empty($this->model->assignments->category->country) )
      $this->xml->writeElement('country_of_origin', $this->model->assignments->category->country);
    
    return $this;
  }
  
  public function rec()
  {
    if( !empty($this->model->recommends) )
    {
      $rec = implode(', ', array_map(function (Recommend $recommended) {
        return $recommended->id;
      }, $this->model->recommends));
      $this->xml->writeElement('rec', $rec);
    }
    
    return $this;
  }
  
  public function end()
  {
    $this->xml->endElement();
    
    return $this;
  }
}