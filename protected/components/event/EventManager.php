<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
use League\Event\Emitter;
Yii::import('frontend.components.event.FrontendEvent');

class EventManager extends CApplicationComponent
{
  /** @var string Создан объект заказа в памяти, не БД*/
  const ORDER_MAKE = 'order.make';

  const CONTROLLER_BEFORE_RENDER = 'controller.beforeRender';

  const ORDER_AFTER_UPDATE = 'order.afterUpdate';

   /** Событие возникает перед сохранении заказа */
  const ORDER_BEFORE_CREATE = 'order.beforeCreate';

  /** Событие возникает при успешном сохранении заказа */
  const ORDER_CREATED = 'order.created';

  /** Событие возникает при успешном сохранении заказа и после рендеринга*/
  const ORDER_CREATED_ENDED_RENDER = 'order.created.afterRender';

  const FAST_ORDER_CREATED = 'fastOrder.afterCreate';

  const FAST_ORDER_CREATED_ENDED_RENDER = 'fastOrder.afterRender';

  const ORDER_REQUESTED_ENDED_RENDER = 'requestOrder.afterRender';

  const CALLBACK_SAVE = 'callback.save';

  const CALLBACK_AFTER_RENDER = 'callback.afterRender';

  /** @var  \League\Event\Emitter */
  private $emitter;

  /**
   * @var FrontendEvent
   */
  private $frontendEvent;

  public function init()
  {
    $this->emitter = new Emitter();
    $this->loadEvents(Yii::getPathOfAlias('frontend.config') . '/events.php');
    if(Yii::app()->params['mode'] == 'frontend')
      $this->frontendEvent = new FrontendEvent();
    if(Yii::app()->params['mode'] == 'backend')
      $this->loadEvents(Yii::getPathOfAlias('backend.config') . '/events.php');
  }

  /**
   * Добавляет слушателя к событию
   * @param $event
   * @param $listener
   * @param null $priority
   */
  public function attach($event, $listener, $priority = null)
  {
    $this->emitter->addListener($event, $listener, $priority);
  }

  /**
   * Вызов события $event
   * @param $event
   *
   * @return mixed
   */
  public function trigger($event)
  {
    return call_user_func_array([$this->emitter, 'emit'], func_get_args());
  }

  /**
   * Вызов события $event по событию onEndRequest.
   *
   * @param $event
   * @param $data
   *
   * @throws CException
   */
  public function triggerEndRequest($event, $data)
  {
    $this->makeAfterEnd(function (CEvent $e) use ($event, $data) {
      Yii::app()->eventManager->trigger($event, $data);
    });
  }

  /**
   * @param Callable $closure
   *
   * @throws CException
   */
  public function makeAfterEnd($closure)
  {
    Yii::app()->attachEventHandler('onEndRequest', $closure);
  }

  /**
   * @return FrontendEvent
   */
  public function getFrontend()
  {
    return $this->frontendEvent;
  }

  /**
   * Прикрепляет слушателей к событию из файла конфигурации /protected/config/events.php
   *
   * @param $eventsFile
   */
  private function loadEvents($eventsFile)
  {
    $events = require_once($eventsFile);

    foreach($events as $event => $listeners)
      foreach($listeners as $listener)
        $this->attach($event, $listener);
  }
}