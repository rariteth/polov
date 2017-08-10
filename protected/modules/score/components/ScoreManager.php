<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components;

use argilla\modules\score\components\events\BurnOffScoreEvent;
use argilla\order\domains\Order;

use argilla\modules\score\components\events\AddScoreEvent;
use argilla\modules\score\components\events\ChargeOffScoreEvent;
use argilla\modules\score\components\events\RestoreAddedScoreEvent;
use argilla\modules\score\components\events\RestoreChargedOffScoreEvent;
use argilla\modules\score\components\events\CorrectChargedOffScoreEvent;
use argilla\modules\score\components\events\CorrectByManagerEvent;

class ScoreManager
{
  protected $scoreApi;

  public function __construct()
  {
    $this->scoreApi = new ScoreApi();
  }

  public function completeOrder(Order $order)
  {
    $this->scoreApi->setUserId($order->getBuyer()->getId());
    $this->scoreApi->handleEvent(new AddScoreEvent($order));
    $this->scoreApi->handleEvent(new CorrectChargedOffScoreEvent($order));
  }

  public function cancelOrder(Order $order)
  {
    $this->scoreApi->setUserId($order->getBuyer()->getId());
    $this->scoreApi->handleEvent(new RestoreChargedOffScoreEvent($order));
    $this->scoreApi->handleEvent(new RestoreAddedScoreEvent($order));
  }

  public function createOrder(Order $order)
  {
    $this->scoreApi->setUserId($order->getBuyer()->getId());
    $this->scoreApi->handleEvent(new ChargeOffScoreEvent($order));
    $this->scoreApi->setSpendScore(0, 0);
  }

  public function burnOffScore($userId)
  {
    $this->scoreApi->setUserId($userId);
    $this->scoreApi->handleEvent(new BurnOffScoreEvent());
  }

  public function correctByManager($userId, $score, $description)
  {
    $this->scoreApi->setUserId($userId);
    $this->scoreApi->handleEvent(new CorrectByManagerEvent($score, $description));
  }

  public function getSpendScore()
  {

  }

  public function setSpendScore($score)
  {

  }
}