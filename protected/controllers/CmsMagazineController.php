<?php
class CmsMagazineController extends FController
{
  public function actionVerification()
  {
    //Отключаем debugToolBar
    if( isset(Yii::app()->log) && method_exists(Yii::app()->log, 'getRoutes')  )
    {
      Yii::app()->log->getRoutes()[1]->enabled = false;
    }

    echo 'b74d1ea861a2702905f8c30e430ef5aa';
  }
}