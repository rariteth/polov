<?php
namespace argilla\modules\remainder\components\filters;

use argilla\modules\remainder\components\PickpointManager;
use Yii, Product, CDbCriteria;
use DaoWarehouse;

Yii::import('share.components.dao.DaoWarehouse');

class PickpointProductFilter
{
  /**
   * @param Product[] $products
   *
   * @return array
   */
  public function filter(array $products)
  {
    $pickpointManager = new PickpointManager();
    $selectedPickpointId = $pickpointManager->getSelectedPickpointId();

    $cityId = $this->getCityId();
    $filteredProducts = [];

    foreach($products as $product)
    {
      foreach($pickpointManager->getPickpointListByOffers($product->getOffers()) as $pickpoint)
      {
        if( !empty($selectedPickpointId) )
        {
          if( $selectedPickpointId == $pickpoint->getWarehouse()->getId() )
          {
            $product->setPresetOffer($pickpoint->getOffer());
            $filteredProducts[] = $product;
          }
        }
        else if( $pickpoint->getWarehouse()->city_id == $cityId )
        {
          $product->setPresetOffer($pickpoint->getOffer());
          $filteredProducts[] = $product;
        }
      }
    }

    return $filteredProducts;
  }

  public function getAvailableProductsIdList()
  {
    $cityId = $this->getCityId();
    $dao = new DaoWarehouse();
    $warehousesIdList = array_keys($dao->getWarehousesByAttributes(['city_id' => $cityId], false, 'sync_id'));

    $criteria = new CDbCriteria();
    $criteria->select = 'product_sync_id';
    $criteria->addInCondition('warehouse_sync_id', $warehousesIdList);
    $criteria->addCondition('amount > 0');
    $productsIdList = array_keys($dao->getRemaindersByCriteria($criteria, false, 'product_sync_id'));

    return $productsIdList;
  }

  private function getCityId()
  {
    return Yii::app()->location->getCurrentLocation()->getId();
  }
}