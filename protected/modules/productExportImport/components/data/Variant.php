<?php

namespace argilla\modules\productExportImport\components\data;

class Variant
{
  protected $variantId;

  protected $variantName;

  protected $parameterId;

  /**
   * Variant constructor.
   *
   * @param $variantId
   * @param $variantName
   * @param $parameterId
   */
  public function __construct($variantName, $parameterId, $variantId = null)
  {
    $this->variantId = $variantId;
    $this->variantName = $variantName;
    $this->parameterId = $parameterId;
  }

  /**
   * @return mixed
   */
  public function getVariantId()
  {
    return $this->variantId;
  }

  /**
   * @param mixed $variantId
   *
   * @return Variant
   */
  public function setVariantId($variantId)
  {
    $this->variantId = $variantId;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getVariantName()
  {
    return $this->variantName;
  }

  /**
   * @param mixed $variantName
   *
   * @return Variant
   */
  public function setVariantName($variantName)
  {
    $this->variantName = $variantName;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getParameterId()
  {
    return $this->parameterId;
  }

  /**
   * @param mixed $parameterId
   *
   * @return Variant
   */
  public function setParameterId($parameterId)
  {
    $this->parameterId = $parameterId;

    return $this;
  }
}