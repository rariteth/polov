<?php


namespace argilla\modules\remainder\components\logisticRules;

use argilla\modules\paymentSystem\entity\Merchant;

interface LogisticRuleInterface
{
  public function __construct(Merchant $merchant);

  public function getPickpointList(): array;

  public function getWarehouseList(): array;
}