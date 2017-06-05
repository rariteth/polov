<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FrontendEvent
{
  const ON_LOAD_PAGE = 'load.page';

  public function raiseEvent($eventName, $data = [])
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'#'.$eventName, $this->getEventCode($eventName, $data), CClientScript::POS_END);
  }

  public function getEventCode($eventName, $data)
  {
    return "argilla.event.raise('{$eventName}', ".json_encode($data).");";
  }
}