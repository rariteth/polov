<?php
namespace argilla\ext\retailCrm\components;

use argilla\core\traits\Singleton;

/**
 * Class RetailCrmHelper
 * @method static RetailCrmHelper getInstance()
 * @mixin Singleton
 */
class RetailCrmHelper
{
  use Singleton;

  const PRODUCT_PREFIX = '';

  const OFFER_PREFIX = '';

  public function createProductId($id)
  {
    return self::PRODUCT_PREFIX.$id;
  }

  public function createOfferId($id)
  {
    return self::OFFER_PREFIX.$id;
  }
}