<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.CommonDao');

class BWysiwygTypeController extends BController
{
  public $name = 'Настройки WysiwygType';

  public $showInMenu = false;

  public function actionIndex()
  {
    if( !Yii::app()->request->isAjaxRequest )
      throw new CHttpException('404');

    $id = Yii::app()->request->getParam('id');
    $url = Yii::app()->request->getParam('url');
    $type = Yii::app()->request->getParam('type');

    $dao = new CommonDao('{{wysiwyg_type}}');
    $dao->insertOrUpdate(['id' => $id, 'url' => $url], ['type' => $type]);
  }
}