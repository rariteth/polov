<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\order\domains\Order;

use Yii, UserScoreEvent, DaoProduct, ViewHelper;

Yii::import('frontend.modules.score.models.UserScoreEvent');

abstract class AbstractScoreEvent
{
  abstract public function getEventId();

  abstract public function getEventData();

  public function getDescription()
  {
    return ViewHelper::replace($this->templateDescription, ['orderId' => $this->getEventData()]);
  }

  abstract public function getScore();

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