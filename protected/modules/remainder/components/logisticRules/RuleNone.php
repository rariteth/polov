<?php

namespace argilla\modules\remainder\components\logisticRules;

use argilla\modules\paymentSystem\entity\Merchant;

class RuleNone implements LogisticRuleInterface
{
  public function __construct(Merchant $merchant)
  {

  }

  public function getPickpointList(): array
  {
    return [];
  }

  public function getWarehouseList(): array
  {
    return [];
  }
}