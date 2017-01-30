<?php

namespace argilla\marketing\admitad;

use Yii;
use CHttpCookie;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class VisitorListener extends \League\Event\AbstractListener
{

  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    if(Yii::app()->request->getParam('anid') !== 'admitad')
      return false;

    $cookie = 'admitad_uid';
    $uid = Yii::app()->request->getParam('uid');

    if(!Yii::app()->request->cookies[$cookie])
      Yii::app()->request->cookies[$cookie] = new CHttpCookie($cookie, $uid);
  }
}