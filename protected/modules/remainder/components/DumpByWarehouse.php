<?php

namespace argilla\modules\remainder\components;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\repository\MerchantRepository;
use argilla\modules\remainder\components\logisticRules\LogisticRuleFactory;
use argilla\modules\remainder\components\logisticRules\LogisticRuleInterface;
use argilla\modules\remainder\RemainderConfig;
use DaoCommon;
use Yii, DaoWarehouse, Arr;

Yii::import('share.components.dao.DaoWarehouse');
Yii::import('share.helpers.Arr');

class DumpByWarehouse
{
  private $warehouseList;

  private $daoWarehouse;

  private $daoCity;

  /**
   * @param $data
   * -1 - в наличии
   * 0 - не в наличи
   *
   * @return array
   */
  public static function getValue($data)
  {
    if( $cityIdList = Arr::get($data['customData'], 'cityIdList') )
    {
      return array_merge([-1], $cityIdList);
    }

    return [0];
  }

  public function __construct()
  {
    $this->daoWarehouse = new DaoWarehouse();
    $this->daoCity = new DaoCommon('{{geoip}}');
  }

  /** Данный метод вызывается итератором */
  public function fetch(\CEvent $event)
  {
    $event->sender->customData['availableCityIdList'] = $this->getCityIdList($event->params['keys']);
  }

  private function getCityIdList($productIdList)
  {
    $criteria = new \CDbCriteria();
    $criteria->addCondition('amount > 0');
    $criteria->addInCondition('product_sync_id', $productIdList);
    $reminderList = $this->daoWarehouse->getRemaindersByCriteria($criteria);

    $allCityIdList = array_map(function (array $cityData) {
      return $cityData['id'];
    }, $this->daoCity->getAll(['visible' => 1]));

    $allCityIdList = array_combine($allCityIdList, $allCityIdList);

    $cityIdList = [];

    $merchantRepository = new MerchantRepository(new YiiDbConnection(RemainderConfig::getInstance()->getDbConnection()));
    $allMerchantList = $merchantRepository->getAllByCode("");
    $rules = array_combine(array_keys($allMerchantList), array_map(function (Merchant $merchant) {
      return LogisticRuleFactory::build($merchant);
    }, $allMerchantList));

    array_walk($reminderList, function ($item) use (&$cityIdList, $rules, $allCityIdList) {

      if( !($warehouse = Arr::get($this->getWarehouseList(), $item['warehouse_sync_id'])) )
        return;

      $cityIdList[$item['product_sync_id']]['cityIdList'][$warehouse['city_id']] = $warehouse['city_id'];

      /** @var LogisticRuleInterface $rule */
      $rule = $rules[$warehouse['merchant_id']];

      foreach($rule->getWarehouseList() as $innerItem)
      {
        if( empty($innerItem['show_for_user'])
          && empty($innerItem['city_id'])
          && ($innerItem['sync_id'] == $item['warehouse_sync_id'])
          && floatval($item['amount']) > 0 )
        {
          $cityIdList[$item['product_sync_id']]['cityIdList'] = $allCityIdList;
        }
        else
          $cityIdList[$item['product_sync_id']]['cityIdList'][$innerItem['city_id']] = $innerItem['city_id'];
      }
    });

    return $cityIdList;
  }

  /**
   * @return array
   */
  private function getWarehouseList()
  {
    if( is_null($this->warehouseList) )
    {
      $this->warehouseList = [];

      $criteria = new \CDbCriteria(['condition' => 'merchant_id > 0']);
      $warehouseList = $this->daoWarehouse->getWarehousesByCriteria($criteria);
      array_walk($warehouseList, function ($item) {
        $this->warehouseList[$item['sync_id']] = $item;
      });
    }

    return $this->warehouseList;
  }
}