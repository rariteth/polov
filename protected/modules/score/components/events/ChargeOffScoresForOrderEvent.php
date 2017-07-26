<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\order\domains\Order;

use PriceHelper, Arr, DaoProduct, UserScoreEvent, ViewHelper, Yii;

Yii::import('frontend.modules.score.models.UserScoreEvent');

class ChargeOffScoresForOrderEvent extends AbstractScoreEvent
{
  public function __construct(Order $order, $userScoreLimit = 0)
  {
    $this->orderId = $order->getId();
    $this->scores = $this->calcScores($order);
    $event = $this->getScoreEvent();
    $this->templateDescription = $event->description;
  }

  public function getEventId()
  {
    return UserScoreEvent::CHARGE_FOR_ORDER;
  }

  public function getEventData()
  {
    return $this->orderId;
  }

  public function getDescription()
  {
    return ViewHelper::replace($this->templateDescription, ['orderId' => $this->getEventData()]);
  }

  public function getScore()
  {
    return $this->scores;
  }

  protected function calcScores(Order $order)
  {
    $productsData = $this->getProductsData($order);

    $scores = -20;

    /*    foreach($order->getProducts() as $product)
    {
      if( !($productData = Arr::get($productsData, $product->getOwnerId())) )
        continue;

      if( empty($productData['score_percent']) )
        continue;

      $scores += PriceHelper::calcPercent($productData['price'], $productData['score_percent']) * $product->getCount();
    }*/

    return $scores;
  }
}