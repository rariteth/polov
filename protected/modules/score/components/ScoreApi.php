<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components;

use argilla\collection\FBasket;
use argilla\modules\score\components\events\AbstractScoreEvent;
use argilla\modules\score\components\events\AddScoreEvent;
use argilla\modules\score\components\events\ChargeOffScoreEvent;
use argilla\modules\score\components\events\RestoreAddedScoreEvent;
use argilla\modules\score\components\events\RestoreChargedOffScoreEvent;
use argilla\modules\score\components\events\CorrectChargedOffScoreEvent;
use argilla\order\entity\Order;
use Yii, RuntimeException, DateTime, DateInterval;
use Arr, DaoAssignment, CDbCriteria, CHtml;

class ScoreApi
{
  private $daysUntilBurn = 90;

  private $daoScore;

  private $userId;

  private $balanceAllowed;

  private $balance;

  public function __construct()
  {
    $this->daoScore = new DaoScore();
  }

  public function setUserId($userId)
  {
    $this->userId = $userId;
  }

  public function handleEvent(AbstractScoreEvent $event)
  {
    $event->setScoreApi($this);

    if( $event instanceof AddScoreEvent )
      $this->add($event);
    else if( $event instanceof ChargeOffScoreEvent )
      $this->chargeOff($event);
    else if( $event instanceof RestoreChargedOffScoreEvent )
      $this->restoreChargedOff($event);
    else if( $event instanceof RestoreAddedScoreEvent )
      $this->restoreAdded($event);
    else if( $event instanceof CorrectChargedOffScoreEvent )
      $this->correct($event);
    else
      throw new RuntimeException('Ошибка! Не извертый class '.get_class($event));

    $this->recalculateBalance();
  }

  public function getBalance($force = false)
  {
    if( is_null($this->balance) || $force )
    {
      $this->balance = $this->calc(new DateTime());
    }

    return $this->balance;
  }

  public function getBalanceAllowedForBasket(FBasket $basket)
  {
    if( is_null($this->balanceAllowed) )
    {
      $orderFactory = new \argilla\order\factory\BasketOrderFactory();
      $order = $orderFactory->create(null, null, null, $basket);
      $this->getBalanceAllowedForOrder($order);
    }

    return $this->balanceAllowed;
  }

  public function getBalanceAllowedForOrder(Order $order)
  {
    if( is_null($this->balanceAllowed) )
    {
      $daoAssignment = new DaoAssignment();

      $idList = [];
      foreach($order->getProducts() as $product)
        $idList[$product->getOwnerId()] = $product->getOwnerId();

      $criteria = new CDbCriteria();
      $criteria->select = 'section_id, product_id';
      $criteria->addInCondition('product_id', $idList);
      $assignments = CHtml::listData($daoAssignment->getAssignmentsRaw($criteria), 'product_id', 'section_id');
      $sections = Arr::indexBy($daoAssignment->getStructureElements(DaoAssignment::PRODUCT_SECTION_TABLE, ['id' => $assignments]), 'id');

      $maxAllowedValue = 0;

      foreach($order->getProducts() as $product)
      {
        if( !($sectionId = Arr::get($assignments, $product->getOwnerId())) )
          continue;

        if( !($sectionData = Arr::get($sections, $sectionId)) )
          continue;

        $maxScore = intval($product->getPrice() - floatval($sectionData['minimal_price']));

        /**
         * Если товар стоит дешевле минимальной цены
         */
        if( $maxScore < 0 )
          $maxScore = 0;

        $maxAllowedValue += $maxScore * $product->getCount();
      }

      $this->balanceAllowed = $maxAllowedValue;
    }

    return $this->balanceAllowed;
  }

  public function getScoreList($orderIdList)
  {
    $items = $this->daoScore->getAllScoreRecords(['event_data' => $orderIdList, 'user_id' => $this->getUserId(), 'user_score_event_id' => DaoScore::ADD_FOR_ORDER]);

    $data = [];
    foreach($items as $item)
    {
      $data[$item['event_data']] = $item['score'];
    }

    return $data;
  }

  public function calc(DateTime $date)
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('user_id', $this->getUserId());
    //$criteria->addCondition('last_date < "'.$date->format('Y-m-d').'"');
    //$criteria->params = [':date' => $date->format('Y-m-d')];

    $data = $this->daoScore->getAllScoreRecordsByCriteria($criteria);

    $receipt = 0;
    foreach($data as $item)
    {
      if( in_array($item['user_score_event_id'], [DaoScore::ADD_FOR_ORDER, DaoScore::RESTORE_CHARGED_FOR_ORDER]) )
      {
        $lastDate = DateTime::createFromFormat('Y-m-d', $item['last_date']);
        if( $lastDate->getTimestamp() < $date->getTimestamp() )
        {
          continue;
        }
      }

      $receipt += $item['score'];
    }

    return $receipt;
  }

  public function setSpendScoreFromBasket(FBasket $basket)
  {
    if( Yii::app()->request->getParam('action') === 'applyScore' )
    {
      $score = intval(Arr::get(Yii::app()->request->getParam($basket->keyCollection), 'score'));
    }
    else
    {
      $score = $this->getSpendScore();
    }

    $allowedForSpend = $this->getBalanceAllowedForBasket($basket);

    $this->setSpendScore($score, $allowedForSpend);
  }

  public function setSpendScore($score, $allowedForSpend)
  {
    $allowedToSpend = min($this->getBalance(), $allowedForSpend);
    if( $score > $allowedToSpend )
      $score = $allowedToSpend;

    Yii::app()->session['__bonus_score'] = $score;
  }

  public function getSpendScore()
  {
    return Yii::app()->session['__bonus_score'];
  }

  /**
   * Начисление
   *
   * @param AbstractScoreEvent $event
   */
  protected function add(AbstractScoreEvent $event)
  {
    if( empty($event->getScore()) )
      return;

    if( $this->isSetEventRecord($event) )
      return;

    $date = new DateTime();
    $date->add(new DateInterval('P'.$this->daysUntilBurn.'D'));
    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'score' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getOrderId(),
      'last_date' => $date->format('Y-m-d'),
    ]);
  }

  /**
   * Списание
   *
   * @param AbstractScoreEvent $event
   */
  protected function chargeOff(AbstractScoreEvent $event)
  {
    if( empty($event->getScore()) )
      return;

    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'score' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getOrderId(),
      'last_date' => (new DateTime())->format('Y-m-d'),
    ]);
  }

  /**
   * Отмена списания
   *
   * @param AbstractScoreEvent $event
   */
  protected function restoreChargedOff(AbstractScoreEvent $event)
  {
    if( empty($event->getScore()) )
      return;

    if( $this->isSetEventRecord($event) )
      return;

    $date = new DateTime();
    $date->add(new DateInterval('P'.$this->daysUntilBurn.'D'));
    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'score' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getOrderId(),
      'last_date' => $date->format('Y-m-d'),
    ]);
  }

  /**
   * Отмена начисления

   *
*@param RestoreAddedScoreEvent $event
   */
  protected function restoreAdded(RestoreAddedScoreEvent $event)
  {
    if( empty($event->getScore()) )
      return;

    if( $this->isSetEventRecord($event) )
      return;

    $date = new DateTime();
    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'score' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getOrderId(),
      'last_date' => $date->format('Y-m-d'),
    ]);
  }

  protected function correct(CorrectChargedOffScoreEvent $event)
  {
    $this->daoScore->updateScore(
      [
        'score' => $event->getScore(),
        'last_date' => (new DateTime())->format('Y-m-d')
      ],
      [
        'user_id' => $this->getUserId(),
        'user_score_event_id' => $event->getEventId(),
        'event_data' => $event->getOrderId(),
      ]
    );
  }

  protected function isSetEventRecord(AbstractScoreEvent $event)
  {
    $record = $this->daoScore->getScoreRecord([
      'user_id' => $this->getUserId(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getOrderId(),
    ]);

    return $record ? 1 : 0;
  }

  protected function recalculateBalance()
  {
    $daoUser = new \DaoUser();
    $daoUser->updateUserProfile(['score' => $this->getBalance(true)], ['user_id' => $this->getUserId()]);
  }

  private function getUserId()
  {
    if( !empty($this->userId) )
      return $this->userId;

    throw new RuntimeException('Ошибка! Не задан userId');
  }
}