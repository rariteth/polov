<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 16:37)
 */

namespace argilla\catalog\yml;


use argilla\catalog\yml\entity\Product;
use XMLWriter;

class YmlOfferBuilder
{
  /** @var XMLWriter */
  private $xml;

  /** @var Product */
  private $model;

  /**
   * YmlOfferBuilder constructor.
   * @param XMLWriter $xml
   * @param Product $model
   */
  public function __construct(XMLWriter $xml, Product $model)
  {
    $this->xml = $xml;
    $this->model = $model;
  }

  public function begin()
  {
    $this->xml->startElement('offer');
    $this->xml->writeAttribute('id', $this->model->id);
    $this->xml->writeAttribute('available', $this->model->isAvailable() ? 'true' : 'false');
    return $this;
  }

  public function url()
  {
    $this->xml->writeElement('url', $this->model->url);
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
    if ($old > $current && $current / $old < 0.955) {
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
    return $this;
  }

  public function picture()
  {
    if ($image = $this->model->getImage()) {
      $this->xml->writeElement('picture', $image->name);
    }
    return $this;
  }

  public function store()
  {
    return $this;
  }

  public function pickup()
  {
    return $this;
  }

  public function getDeliveryOptions()
  {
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
    return $this;
  }

  public function countryOfOrigin()
  {
    return $this;
  }

  public function rec()
  {
    return $this;
  }

  public function end()
  {
    $this->xml->endElement();
    return $this;
  }
}