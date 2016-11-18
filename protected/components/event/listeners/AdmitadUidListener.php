<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class AdmitadUidListener extends \League\Event\AbstractListener
{

  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    $key = 'admitad_uid';
    if(Yii::app()->request->getParam($key) && !isset(Yii::app()->request->cookies[$key]))
    {
      Yii::app()->request->cookies[$key] = new CHttpCookie($key, Yii::app()->request->getParam($key));
    }
  }
}