<?php

namespace argilla\marketing\actionpay;

use League\Event\AbstractListener;
use League\Event\EventInterface;
use CHttpCookie;


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class VisitorListener extends AbstractListener
{
  private $key = 'actionpay';

  public function handle(EventInterface $event)
  {
    if($this->isNewVisitor())
      $this->saveCookie();
  }

  public function getRequestParam($name = null)
  {
    $name = $name === null ? $this->key : $name;
    return \Yii::app()->request->getParam($name);
  }

  public function hasCookie($name = null)
  {
    $name = $name === null ? $this->key : $name;
    return isset(\Yii::app()->request->cookies[$name]);
  }

  public function isNewVisitor()
  {
    return $this->getRequestParam() && !$this->hasCookie();
  }

  public function saveCookie()
  {
    $cookie = new CHttpCookie($this->key, $this->getRequestParam(), ['expire' => strtotime('+30 day')]);
    return \Yii::app()->request->cookies[$this->key] = $cookie;
  }
}