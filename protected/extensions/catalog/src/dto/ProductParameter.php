<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class ProductParameter
{
  /** @var  integer */
  public $id;

  public $productId;

  /** @var  string | array */
  public $value;

  /**
   * @var ProductParameterVariant
   */
  public $variant;

  /**
   * @var ProductParameterName
   */
  public $parameterName;
}