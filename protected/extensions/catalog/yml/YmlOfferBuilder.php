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

  public function end()
  {
    $this->xml->endElement();
    return $this;
  }
}