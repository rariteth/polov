<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
use League\Event\Emitter;
Yii::import('frontend.components.event.FrontendEvent');

class EventManager extends CApplicationComponent
{
  const CONTROLLER_BEFORE_RENDER = 'controller.beforeRender';

  const ORDER_AFTER_UPDATE = 'order.afterUpdate';

  /** Событие возникает при успешном сохранении Заказа звонка */
  const ORDER_AFTER_CREATE = 'order.afterCreate';

  /** Событие возникает при успешном сохранении заказа и после рендеринга*/
  const ORDER_AFTER_RENDER = 'order.afterRender';

  const FAST_ORDER_AFTER_CREATE = 'fastOrder.afterCreate';

  const FAST_ORDER_AFTER_RENDER = 'fastOrder.afterRender';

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
    $this->frontendEvent = new FrontendEvent();
    $this->loadEvents();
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
   * Вызов события.
   * @param $event
   *
   * @return mixed
   */
  public function trigger($event)
  {
    return call_user_func_array([$this->emitter, 'emit'], func_get_args());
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
   */
  private function loadEvents()
  {
    $events = require(Yii::getPathOfAlias('frontend.config') . '/events.php');

    foreach($events as $event => $listeners)
      foreach($listeners as $listener)
        $this->attach($event, $listener);
  }
}