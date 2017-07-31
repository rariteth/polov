<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\modules\score\components\DaoScore;
use argilla\order\domains\Order;

use PriceHelper, Arr, Yii;

class AddScoresEvent extends AbstractScoreEvent
{
  protected $scores;

  protected $orderId;

  public function __construct(Order $order)
  {
    $this->orderId = $order->getId();
    $this->scores = $this->calcScores($order);
  }

  public function getEventId()
  {
    return DaoScore::ADD_FOR_ORDER;
  }

  public function getOrderId()
  {
    return $this->orderId;
  }

  public function getScore()
  {
    return $this->scores;
  }

  protected function calcScores(Order $order)
  {
    $productsData = $this->getProductsData($order);

    $scores = 0;

    foreach($order->getProducts() as $product)
    {
      if( !($productData = Arr::get($productsData, $product->getOwnerId())) )
        continue;

      if( empty($productData['score_percent']) )
        continue;

      $scores += PriceHelper::calcPercent($productData['price'], $productData['score_percent']) * $product->getCount();
    }

    return intval($scores);
  }
}