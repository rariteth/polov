<?php

namespace argilla\modules\remainder\components;

use argilla\collection\base\AbstractCollection;
use argilla\modules\remainder\components\logisticRules\LogisticRuleFactory;
use argilla\modules\remainder\models\Warehouse;
use argilla\order\interfaces\PickpointManagerInterface;
use Arr;

class PickpointManager implements PickpointManagerInterface
{
  /** @var AbstractCollection */
  private $collection;

  private $selectedWarehouse;

  private $selectedPickpointStorage;

  public function __construct($collection = null)
  {
    if( !isset($collection) )
      $this->collection = \Yii::app()->controller->basket->getCollection();
    else
      $this->collection = $collection;

    $this->selectedPickpointStorage = new SelectedPickpointStorage($this->collection);
  }

  /**
   * @return Warehouse[]
   */
  public function getPickpointList()
  {
    $remainderManager = new \RemainderManager();

    $offers = [];
    foreach($this->collection as $item)
    {
      if( $item instanceof \ProductOffer )
        $offers[] = $item;
    }

    $remainderList = $remainderManager->createRemainderListByOffers($offers);
    $warehouses = $remainderList->getWarehouses();
    $warehouses = $this->filterPickpoint($warehouses);

    $this->filterWarehouseWithAllOffersInAvailable($warehouses, $remainderList);

    return $warehouses;
  }

  /**
   * @return Warehouse|null
   */
  public function getSelectedWarehouse()
  {
    return $this->selectedWarehouse;
  }

  public function fillForm(\FOrderForm $form)
  {
    //Удалем pickpoint_id из сессии и работаем с тем что выбрано в коллекции
    $form->getDeliveryForm()->clearField('pickpoint_id');

    if( $selectedPickpointId = $this->getSelectedPickpointId() )
    {
      $form->getDeliveryForm()->model->pickpoint_id = $selectedPickpointId;
      $this->selectedWarehouse = Warehouse::model()->findByPk($selectedPickpointId);
    }
    else
    {
      $form->getDeliveryForm()->model->pickpoint_id = null;
      $this->selectedWarehouse = null;
    }
  }

  /**
   * Метод работает при условии что каждое ТП уникально на каждом складе, по условиям задачи
   *
   * @param \ProductOffer[] $offers
   *
   * @return Pickpoint[]
   */
  public function getPickpointListByOffers(array $offers)
  {
    $remainderManager = new \RemainderManager();
    $remainderList = $remainderManager->createRemainderListByOffers($offers);

    $pickpointList = [];

    $warehouses = $this->filterPickpoint($remainderList->getWarehouses());

    foreach($warehouses as $warehouse)
    {
      foreach($remainderList->getOffers() as $offer)
      {
        if( $remainderList->getAmount($warehouse, $offer) > 0 )
        {
          $pickpointList[$warehouse->getId()] = new Pickpoint($offer, $warehouse);
        }
      }
    }

    $this->sortByAddress($pickpointList);

    return $pickpointList;
  }

  /**
   * @param Pickpoint[] $pickpointList
   */
  public function mergePickpointListWithAvailableToMove(array &$pickpointList)
  {
    if( empty($pickpointList) )
      return;

    $warehouseList = $this->getWarehouseListAvailableToMove($pickpointList);

    $cheapestOffers = $this->getCheapestOfferForMerchant($pickpointList);
    $cheapestOffer = $this->getCheapestOffer($pickpointList);

    foreach($warehouseList as $warehouse)
    {
      if( isset($pickpointList[$warehouse->getId()]) )
        continue;

      $offer = isset($cheapestOffers[$warehouse->merchant_id]) ? $cheapestOffers[$warehouse->merchant_id] : $cheapestOffer;
      $pickpointList[$warehouse->getId()] = new Pickpoint($offer, $warehouse, true);
    }
  }

  public function getSelectedPickpointId(): ?string
  {
    return $this->selectedPickpointStorage->getPickpointId();
  }

  public function isNeedWaitDelivery()
  {
    $pickpointList = $this->getPickpointListByOffers(iterator_to_array($this->collection));
    if( Arr::cut($pickpointList, $this->getSelectedPickpointId()) )
    {
      return count($pickpointList) > 0 ? true : false;
    }

    return true;
  }

  /**
   * Возвращает массив с самыми дешовыми торговыми предложениями сгруппированными по merchantId
   * @param Pickpoint[] $pickpointList
   *
   * @return array
   */
  private function getCheapestOfferForMerchant($pickpointList)
  {
    $chipOfferByMerchant = [];
    foreach($pickpointList as $pickpoint)
    {
      $merchantId = $pickpoint->getWarehouse()->merchant_id;

      if( empty($chipOfferByMerchant[$merchantId]) )
      {
        $chipOfferByMerchant[$merchantId] = $pickpoint->getOffer();
      }
      else
      {
        if( $pickpoint->getOffer()->getPrice() < $chipOfferByMerchant[$merchantId]->getPrice() )
          $chipOfferByMerchant[$merchantId] = $pickpoint->getOffer();
      }
    }

    return $chipOfferByMerchant;
  }

  private function getCheapestOffer($pickpointList)
  {
    $chipOffer = null;
    foreach($pickpointList as $pickpoint)
    {
      if( empty($chipOffer) )
      {
        $chipOffer = $pickpoint->getOffer();
      }
      else
      {
        if( $pickpoint->getOffer()->getPrice() < $chipOffer->getPrice() )
          $chipOffer = $pickpoint->getOffer();
      }
    }

    return $chipOffer;
  }

  private function filterWarehouseWithAllOffersInAvailable(array  $warehouses, $remainderList)
  {
    $warehousesCounter = [];
    foreach($warehouses as $warehouseId => $warehouse)
    {
      foreach($this->collection as $item)
      {
        if( $item instanceof \ProductOffer )
        {
          if( ( int)$remainderList->getAmount($warehouse, $item) == 0 )
            continue;

          if( !isset($warehousesCounter[$warehouseId]) )
            $warehousesCounter[$warehouseId] = 1;
          else
            $warehousesCounter[$warehouseId]++;
        }
      }
    }

    $needCount = $this->collection->count();
    $filteredWarehouseIdList = array_keys(array_filter($warehousesCounter, function ($value) use ($needCount) {
      return $value == $needCount;
    }));

    return \Arr::extract($warehouses, $filteredWarehouseIdList, []);
  }

  /**
   * @param Pickpoint[] $pickpointList
   *
   * @return Warehouse[]
   */
  private function getWarehouseListAvailableToMove(array $pickpointList)
  {
    if( empty($pickpointList) )
      return [];

    $merchantList = [];

    foreach($pickpointList as $pickpoint)
    {
      if( empty($merchantList[$pickpoint->getWarehouse()->merchant_id]) )
        $merchantList[$pickpoint->getWarehouse()->merchant_id] = $pickpoint->getWarehouse()->getMerchant();
    }

    $availableWarehousesList = [];
    foreach($merchantList as $merchant)
    {
      $logisticRule = LogisticRuleFactory::build($merchant);
      $availableWarehousesList[] =  $logisticRule->getPickpointList();
    }

    $commonList = [];
    foreach($availableWarehousesList as $list)
    {
      foreach($list as $item)
      {
        /** @var Warehouse $item */
        $commonList[$item->getId()] = $item;
      }
    }

    return $commonList;
  }

  private function sortByAddress(array &$pickpointList)
  {
    $collator = new \Collator('Ru_ru');

    uasort($pickpointList, function (Pickpoint $a, Pickpoint $b) use ($collator) {
      return $collator->compare(
        $this->clearAddressPrefix($a->getWarehouse()->name_site),
        $this->clearAddressPrefix($b->getWarehouse()->name_site)
      );
    });
  }

  private function clearAddressPrefix($address)
  {
    return preg_replace('/^([^\s]+\s+)/', '', $address);
  }

  private function filterPickpoint(array $warehouseList): array
  {
    return array_filter($warehouseList, function (Warehouse $warehouse) {
      return $warehouse->show_for_user;
    });
  }
}