<?php

namespace argilla\modules\choosePickpoint;

use argilla\collection\base\AbstractCollection;
use argilla\core\arr\ArrayFilterInterface;
use argilla\modules\remainder\components\Pickpoint;
use argilla\modules\remainder\components\PickpointManager;
use CHttpException;
use ProductOffer;
use Yii;

class Interactor
{
  private $offerId;

  /** @var PickpointManager */
  private $pickpointManager;

  private $collection;

  /** @var ArrayFilterInterface|null */
  private $filter;

  public function init($offerId, AbstractCollection $collection, ArrayFilterInterface $filter = null)
  {
    $this->offerId = $offerId;
    $this->pickpointManager = new PickpointManager($collection);
    $this->collection = $collection;
    $this->filter = $filter;
  }

  public function getDataContainer(): Container
  {
    $offer = $this->getOffer();

    $pickpointId = $this->pickpointManager->getSelectedPickpointId();
    $pickpointList = $this->pickpointManager->getPickpointListByOffers($offer->product->getOffers());
    $this->pickpointManager->mergePickpointListWithAvailableToMove($pickpointList);

    $availablePickpointList = $this->getAvailableCityList($pickpointList);

    if( $this->filter )
      $this->filter->filter($pickpointList);

    $action = $this->getPresenterAction($offer, $pickpointList, $pickpointId);
    return (new Container())
      ->setOffer($offer)
      ->setPickpointId($pickpointId)
      ->setPickpointList($pickpointList)
      ->setAvailableCityList($availablePickpointList)
      ->setPresenterAction($action);
  }

  private function getPresenterAction($offer, &$pickpointList, $pickpointId)
  {
    if( empty($pickpointList) )
      return Container::ACTION_CHANGE_REGION;

    if( empty($pickpointId) )
      return Container::ACTION_CHOOSE_PICKPOINT;

    if( $this->pickpointListNoContainPickpointId($pickpointList, $pickpointId) )
      return Container::ACTION_DISALLOW_TO_BASKET;

    $this->filterPickpointListPickpointId($pickpointList, $pickpointId);

    if( $this->pickpointListContainOnePickpointId($pickpointList, $pickpointId) )
      return Container::ACTION_TO_BASKET;

    return Container::ACTION_CHOOSE_PICKPOINT;
  }

  private function getAvailableCityList(array $pickpointList)
  {
    return array_values(array_unique(array_map(function (Pickpoint $pickpoint) {
      return $pickpoint->getWarehouse()->city_id;
    }, $pickpointList)));
  }

  private function pickpointListContainOnePickpointId(array $pickpointList, $pickpointId)
  {
    if( count($pickpointList) != 1 )
      return false;

    /** @var Pickpoint $pickpoint */
    foreach($pickpointList as $pickpoint)
    {
      if( $pickpoint->getWarehouse()->getId() == $pickpointId )
        return true;
    }

    return false;
  }

  private function pickpointListNoContainPickpointId($pickpointList, $pickpointId)
  {
    return !isset($pickpointList[$pickpointId]);
  }

  private function getOffer()
  {
    $offer = ProductOffer::model()->findByPk($this->offerId);

    if( !Yii::app()->request->isAjaxRequest || !$offer )
       throw new CHttpException(404, 'Страница не найдена');

    return $offer;
  }

  private function filterPickpointListPickpointId(&$pickpointList, &$pickpointId)
  {
    $pickpointList = [
      $pickpointList[$pickpointId]
    ];
  }
}