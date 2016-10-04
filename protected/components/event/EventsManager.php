<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.components.event.*');
Yii::import('frontend.components.event.events.*');

class EventsManager
{
  /**
   * @var ArgillaEvents
   */
  protected $argillaEvents;

  public function init()
  {
    $this->argillaEvents = new ArgillaEvents();
    $this->argillaEvents->init();
  }

  /**
   * Determines whether an event is defined.
   * An event is defined if the class has a method named like 'onXXX'.
   * Note, event name is case-insensitive.
   *
   * @param string $name the event name
   *
   * @return boolean whether an event is defined
   */
  public function hasEvent($name)
  {
    return $this->argillaEvents->hasEvent($name);
  }

  /**
   * Checks whether the named event has attached handlers.
   *
   * @param string $name the event name
   *
   * @return boolean whether an event has been attached one or several handlers
   */
  public function hasEventHandler($name)
  {
    return $this->argillaEvents->hasEventHandler($name);
  }

  /**
   * Returns the list of attached event handlers for an event.
   *
   * @param string $name the event name
   *
   * @return CList list of attached event handlers for the event
   * @throws CException if the event is not defined
   */
  public function getEventHandlers($name)
  {
    return $this->argillaEvents->getEventHandlers($name);
  }

  /**
   * Attaches an event handler to an event.
   * An event handler must be a valid PHP callback, i.e., a string referring to
   * a global function name, or an array containing two elements with
   * the first element being an object and the second element a method name
   * of the object.
   * An event handler must be defined with the following signature,
   * <pre>
   * function handlerName($event) {}
   * </pre>
   * where $event includes parameters associated with the event.
   * This is a convenient method of attaching a handler to an event.
   * It is equivalent to the following code:
   * <pre>
   * $component->getEventHandlers($eventName)->add($eventHandler);
   * </pre>
   * Using {@link getEventHandlers}, one can also specify the execution order
   * of multiple handlers attaching to the same event. For example:
   * <pre>
   * $component->getEventHandlers($eventName)->insertAt(0,$eventHandler);
   * </pre>
   * makes the handler to be invoked first.
   *
   * @param string $name the event name
   * @param callback $handler the event handler
   *
   * @throws CException if the event is not defined
   * @see detachEventHandler
   */
  public function attachEventHandler($name, $handler)
  {
    $this->argillaEvents->attachEventHandler($name, $handler);
  }

  /**
   * Detaches an existing event handler.
   * This method is the opposite of {@link attachEventHandler}.
   *
   * @param string $name event name
   * @param callback $handler the event handler to be removed
   *
   * @return boolean if the detachment process is successful
   * @see attachEventHandler
   */
  public function detachEventHandler($name, $handler)
  {
    $this->argillaEvents->detachEventHandler($name, $handler);
  }

  /**
   * Raises an event.
   * This method represents the happening of an event. It invokes
   * all attached handlers for the event.
   *
   * @param string $name the event name
   * @param ArgillaEvent|CEvent $event the event parameter
   *
   * @throws CException if the event is undefined or an event handler is invalid.
   */
  public function raiseEvent($name, $event)
  {
    $event = $event instanceof ArgillaEvents ? $event->createYiiEvent() : $event;

    $this->argillaEvents->raiseEvent($name, $event);
  }
}