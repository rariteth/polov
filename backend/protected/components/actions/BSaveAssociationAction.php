<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.components.actions
 */
Yii::import('backend.modules.product.components.*');
Yii::import('backend.modules.product.models.*');
Yii::import('backend.modules.info.models.*');

class BSaveAssociationAction extends CAction
{
  public function run($src, $srcId, $dst)
  {
    if( !(Yii::app()->request->isAjaxRequest) )
      throw new CHttpException(500, 'Некорректный запрос.');

    $ids = Yii::app()->request->getPost('ids');
    $value = Yii::app()->request->getPost('value');

    /**
     * @var BActiveRecord $class
     * @var BActiveRecord $model
     */
    $class = new $src;
    if( !($model = $class->findByPk($srcId)) )
      throw new RuntimeException("Не удалсь найти модель $src с pk = $srcId");

    if( $value )
    {
      BAssociation::model()->updateAssociations($model, $dst, !is_array($ids) ? array($ids) : $ids, !$value);
    }
    else
    {
      BAssociation::model()->deleteAssociations($model, $dst, $ids);
    }

    $this->raiseEventAfterAssociation($model, $dst, $value);
  }

  /**
   * @param BActiveRecord $model
   * @param $destination
   * @param $value
   *
   * @throws CException
   */
  protected function raiseEventAfterAssociation(BActiveRecord $model, $destination, $value)
  {
    $components = $model->findEventsInBehaviors('onAfterAssociation');

    if( $model->hasEvent('onAfterAssociation') )
      $components[] = $model;

    if( empty($components) )
      return;

    $event = new AssociationEvent();
    $event->destination = $destination;
    $event->value = $value;
    foreach($components as $component)
    {
      if( !$component->hasEventHandler('onAfterAssociation') )
        $component->attachEventHandler('onAfterAssociation', array($component, 'onAfterAssociation'));

      $component->raiseEvent('onAfterAssociation', $event);
    }
  }
}