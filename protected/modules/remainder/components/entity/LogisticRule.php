<?php

namespace argilla\modules\remainder\components\entity;

class LogisticRule
{
  private static $BY_DEALER = 'ByDealer';

  private static $BY_MERCHANT = 'ByMerchant';

  private static $BY_NONE = '';

  private $rule;

  public function __construct($rule)
  {
    $this->rule = $rule;
  }

  public function isByDealer(): bool
  {
    return $this->rule == self::$BY_DEALER;
  }

  public function isByMerchant(): bool
  {
    return $this->rule == self::$BY_MERCHANT;
  }

  public function isNone(): bool
  {
    return $this->rule == self::$BY_NONE;
  }
}