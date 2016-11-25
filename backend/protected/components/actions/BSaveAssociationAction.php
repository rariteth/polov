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
Yii::import('backend.components.info.models.*');

Yii::import('backend.components.AssociationManager');

class BSaveAssociationAction extends CAction
{
  public function run($src, $srcId, $dst)
  {
    $sourceModelName = $src;
    $sourceId = $srcId;
    $destinationModelName = $dst;

    if( !(Yii::app()->request->isAjaxRequest) )
      throw new CHttpException(500, 'Некорректный запрос.');

    $id = Yii::app()->request->getPost('ids');
    $idList = !is_array($id) ? array($id) : $id;
    $doAssociation = Yii::app()->request->getPost('value');

    $associationManager = new AssociationManager();

    if( $doAssociation )
      $associationManager->doAssociationByModelName($sourceModelName, $sourceId, $destinationModelName, $idList);
    else
      $associationManager->deleteAssociationByModelName($sourceModelName, $sourceId, $destinationModelName, $idList);
  }
}