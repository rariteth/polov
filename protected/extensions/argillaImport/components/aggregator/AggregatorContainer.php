<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AggregatorContainer
{
  protected $product = array();

  protected $assignments = array();

  protected $parameters = array();

  protected $offers = array();

  protected $rawData = array();

  protected $remainders = array();

  protected $warehouses = array();

  protected $debugInfo;

  public function setProduct($productData)
  {
    $this->product = $productData;
  }

  public function setProductAttribute($attributeName, $value)
  {
    $this->product[$attributeName] = $value;
  }

  public function getProduct()
  {
    return $this->product;
  }

  /**
   * @param $attributeName
   *
   * @return null|string
   */
  public function getProductAttribute($attributeName)
  {
    return isset($this->product[$attributeName]) ? $this->product[$attributeName] : null;
  }

  public function setAssignments($assignments)
  {
    $this->assignments = $assignments;
  }

  public function getAssignments()
  {
    return $this->assignments;
  }

  /**
   * @param ParamContainer[] parameters
   */
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }

  /**
   * @return ParamContainer[]
   */
  public function getParameters()
  {
    return $this->parameters;
  }

  public function setOffers($offers)
  {
    $this->offers = $offers;
  }

  public function getOffers()
  {
    return $this->offers;
  }

  public function setRemainders($remainders)
  {
    $this->remainders = $remainders;
  }

  public function getRemainders()
  {
    return $this->remainders;
  }

  public function setWarehouses($warehouses)
  {
    $this->warehouses = $warehouses;
  }

  public function getWarehouses()
  {
    return $this->warehouses;
  }

  public function setRawData($data)
  {
    $this->rawData = $data;
  }

  public function getRawData()
  {
    return $this->rawData;
  }

  public function setDebugInfo($debugInfo)
  {
    $this->debugInfo = $debugInfo;
  }
}