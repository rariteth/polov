<?php

namespace argilla\modules\choosePickpoint;

use Response;
use ResponseData;
use Yii;

class Presenter
{
  /** @var \CController|\FController */
  private $controller;

  public function __construct()
  {
    $this->controller = Yii::app()->controller;
  }

  public function run(Container $container)
  {
    if( $container->getPresenterAction() == Container::ACTION_DISALLOW_TO_BASKET )
      $this->disallowToBasket();

    if( $container->getPresenterAction() == Container::ACTION_TO_BASKET )
      $this->toBasketNow($container->getPickpointId());

    if( $container->getPresenterAction() == Container::ACTION_CHOOSE_PICKPOINT )
      $this->choosePickpointPickup($container->getOffer(), $container->getPickpointList());

    if( $container->getPresenterAction() == Container::ACTION_CHANGE_REGION )
      $this->changeRegion($container->getAvailableCityList(), $container->getOffer()->getName());
  }

  private function toBasketNow($pickpointId)
  {
    (new Response())->json(
      (new ResponseData())
        ->setCustomData([
          'pickpointId' => $pickpointId,
          'action' => 'buyNow'
        ])
    );

    Yii::app()->end();
  }

  private function disallowToBasket()
  {
    (new Response())->json(
      (new ResponseData())
        ->setCustomData([
          'action' => 'showPopup',
          'selector' => '#pickpoint-error-popup'
        ])
    );

    Yii::app()->end();
  }

  private function changeRegion($availableCityList, $offerName)
  {
    (new Response())->json(
      (new ResponseData())
        ->setCustomData([
          'action' => 'changeRegion',
          'availableCityList' => $availableCityList,
          'text' => $this->getChangeRegionText($offerName)
        ])
    );

    Yii::app()->end();
  }

  private function getChangeRegionText($offerName)
  {
    return $this->controller->textBlockRegister(
      'Текст попапа выбора региона',
      'К сожалению, {productName} отсутствует в магазинах {cityName}.'
      .' Посмотрите этот товар в магазинах других городов.',
      [],
      [
        '{productName}' => $offerName,
        '{cityName}' => Yii::app()->location->getCurrentLocation()->getCity()
      ]
    );
  }

  private function choosePickpointPickup($offer, $pickPointList)
  {
    $this->controller->renderPartial('/product/_choose', ['model' => $offer, 'pickPointList' => $pickPointList]);
    Yii::app()->end();
  }
}