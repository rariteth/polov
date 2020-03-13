<?php

namespace argilla\modules\remainder\components\logisticRules;

use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\remainder\models\Warehouse;

class RuleByMerchant implements LogisticRuleInterface
{
  private $merchant;

  public function __construct(Merchant $merchant)
  {
    $this->merchant = $merchant;
  }

  public function getPickpointList(): array
  {
    return Warehouse::model()->isPickpoint()->findAllByAttributes(['merchant_id' => $this->merchant->getId()]);
  }

  public function getWarehouseList(): array
  {
    return Warehouse::model()->findAllByAttributes(['merchant_id' => $this->merchant->getId()]);
  }


}