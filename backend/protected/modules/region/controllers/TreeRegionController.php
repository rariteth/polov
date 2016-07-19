<?php
/**
 * User: tatarinov
 * Date: 01.11.12
 */
class TreeRegionController extends BController
{
  public $layout = '//layouts/column2';
  public $name = 'Регионы';
  public $position = 10;
  public $modelClass = 'TreeData';

  public function actionIndex($id = 0)
  {
    $modelDataTree = TreeData::model()->findByPk($id);
    $modelDataTree = $modelDataTree ? $modelDataTree : TreeData::model();

    if( !empty($id) )
    {
      $this->performAjaxValidationForSeveralModels(array($modelDataTree));

      if( Yii::app()->request->getPost('TreeData') )
      {
        $modelDataTree->setAttributes(Yii::app()->request->getPost('TreeData'));
        $modelDataTree->save();
      }
    }

    $data = $modelDataTree->getItem($id);

    $this->render('tree', array(
      'modelDataTree' => $modelDataTree,
      'path' => !empty($data) ? implode(' / ', array($data['country'], $data['federal_district'], $data['region'], $data['city'])) : '',
    ));
  }
}
?>