<?php

namespace argilla\modules\remainder\components\logisticRules;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\repository\MerchantRepository;
use argilla\modules\remainder\models\Warehouse;
use argilla\modules\remainder\RemainderConfig;

class RuleByDealer implements LogisticRuleInterface
{
  private $merchant;

  private $merchantRepository;

  public function __construct(Merchant $merchant)
  {
    $this->merchant = $merchant;
    $this->merchantRepository = new MerchantRepository(new YiiDbConnection(RemainderConfig::getInstance()->getDbConnection()));
  }

  public function getPickpointList(): array
  {
    return Warehouse::model()->isPickpoint()->findAllByAttributes(['merchant_id' => $this->getMerchantIdList()]);
  }

  public function getWarehouseList(): array
  {
    return Warehouse::model()->findAllByAttributes(['merchant_id' => $this->getMerchantIdList()]);
  }

  private function getMerchantIdList()
  {
    if( !($dealerCode = $this->merchant->getCode()) )
      return [];

    $merchantList = $this->merchantRepository->getAllByCode($dealerCode);

    $merchantIdList = array_map(function (Merchant $merchant) {
      return $merchant->getId();
    }, $merchantList);

    return $merchantIdList;
  }

}