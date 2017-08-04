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
use argilla\modules\score\components\ScoreApi;
use Yii, DaoProduct, ViewHelper, DateTime;

Yii::import('frontend.share.helpers.ViewHelper');
Yii::import('frontend.share.components.dao.DaoProduct');

abstract class AbstractScoreEvent
{
  protected $scoreApi;

  protected $description;

  abstract public function getEventId();

  abstract public function getOrderId();

  abstract public function getScore();

  public function getDescription()
  {
    if( is_null($this->description) )
    {
      $event = $this->getScoreEvent();

      $this->description = ViewHelper::replace($event['description'], ['orderId' => $this->getOrderId()]);
    }

    return $this->description;
  }

  public function setScoreApi($scoreApi)
  {
    $this->scoreApi = $scoreApi;
  }

  public function getDate()
  {
    $date = new DateTime();
    return $date->format('Y-m-d');
  }

  /**
   * @return ScoreApi
   */
  protected function getScoreApi()
  {
    return $this->scoreApi;
  }

  /**
   * @return array
   */
  protected function getScoreEvent()
  {
    $dao = new DaoScore();

    return $dao->getEvent(['id' => $this->getEventId()]);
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