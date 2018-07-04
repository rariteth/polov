<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class Parameter
{
  /** @var  integer */
  public $id;

  public $productId;

  public $parameterId;

  public $variantId;

  /** @var  string | array */
  public $value;

  /**
   * @var ParameterVariant
   */
  public $variant;

  /**
   * @var ParameterName
   */
  public $parameterName;
}