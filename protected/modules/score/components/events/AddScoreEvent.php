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

use Arr, Yii, WineHelper, DateTime, DateInterval;

class AddScoreEvent extends AbstractScoreEvent
{
  protected $score;

  protected $orderId;

  public function __construct(Order $order)
  {
    $this->orderId = $order->getId();
    $this->score = $this->calcScore($order);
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
    return $this->score;
  }

  public function getDate()
  {
    $date = new DateTime();
    $date->add(new DateInterval('P'.$this->getScoreApi()->daysUntilBurn.'D'));
    return $date->format('Y-m-d');
  }

  protected function calcScore(Order $order)
  {
    $productsData = $this->getProductsData($order);

    $score = 0;

    foreach($order->getProducts() as $product)
    {
      if( !($productData = Arr::get($productsData, $product->getOwnerId())) )
        continue;

      if( empty($productData['score_percent']) )
        continue;

      if( $product->items()->getItemByType('set') )
        continue;

      $score += WineHelper::calcScore($productData['price'], $productData['score_percent'], $product->getCount());
    }

    return intval($score);
  }
}