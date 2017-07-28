<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\order\domains\Order;
use argilla\modules\score\components\ScoreApi;
use Yii, UserScoreEvent, DaoProduct, ViewHelper;

Yii::import('frontend.modules.score.models.UserScoreEvent');

abstract class AbstractScoreEvent
{
  protected $scoreApi;

  protected $description;

  abstract public function getEventId();

  abstract public function getEventData();

  abstract public function getScore();

  public function getDescription()
  {
    if( $this->description )
    {
      $event = $this->getScoreEvent();

      $this->description = ViewHelper::replace($event->description, ['orderId' => $this->getEventData()]);
    }

    return $this->description;
  }

  public function setScoreApi($scoreApi)
  {
    $this->scoreApi = $scoreApi;
  }

  /**
   * @return ScoreApi
   */
  protected function getScoreApi()
  {
    return $this->scoreApi;
  }

  /**
   * @return UserScoreEvent
   */
  protected function getScoreEvent()
  {
    return UserScoreEvent::model()->findByPk($this->getEventId());
  }

  protected function getProductsData(Order $order)
  {
    $idList = [];
    foreach($order->getProducts() as $product)
    {
      $idList[$product->getOwnerId()] = $product->getOwnerId();
    }

    return $this->getProductDataByIdList($idList);
  }

  protected function getProductDataByIdList($idList)
  {
    $productDao = new DaoProduct();

    return $productDao->getProductsByAttributes(['id' => $idList], true, 'id');
  }
}