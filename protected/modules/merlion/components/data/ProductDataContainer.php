<?php

namespace argilla\modules\merlion\components\data;

class ProductDataContainer
{
  private $id;

  private $product;

  private $parameters;

  public function __construct($productData, string $id = null)
  {
    $this->id = $id;
    $this->product = $productData;
  }

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param string $id
   *
   * @return ProductDataContainer
   */
  public function setId(string $id): ProductDataContainer
  {
    $this->id = $id;

    return $this;
  }

  public function getProduct()
  {
    return $this->product;
  }

  /**
   * @return mixed
   */
  public function getParameters()
  {
    return $this->parameters;
  }

  /**
   * @param mixed $parameters
   *
   * @return ProductDataContainer
   */
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;

    return $this;
  }

  public function addParameter($parameter)
  {
    $this->parameters[] = $parameter;
  }
}