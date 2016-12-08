<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BOrderDeliveryTypeItemController extends BController
{
  public $name = 'Дополнительные пралиа доставки';

  public $modelClass = 'BOrderDeliveryTypeItem';

  public $showInMenu = false;

  /**
   * @param BOrderDeliveryTypeItem $model
   */
  protected function actionSave($model)
  {
    $model->order_delivery_type_id = Yii::app()->request->getQuery('order_delivery_type_id', $model->order_delivery_type_id);
    parent::actionSave($model);
  }
}