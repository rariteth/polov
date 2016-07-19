<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class TreeGeoIpController extends BController
{
  public $layout     = '//layouts/column2';
  public $name       = 'GeoIP';
  public $position   = 10;
  public $modelClass = 'TreeGeoIp';

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);
    return $actions;
  }

  public function actionIndex($id = 0)
  {
    if( !($model = TreeGeoIp::model()->findByPk($id)) )
      $model = TreeGeoIp::model();

    $modelData = TreeData::model()->findByPk($id);
    if( !$modelData )
      $modelData = new TreeData();

    if( !empty($id) )
      $this->update($id, $model, $modelData);

    $this->render('tree', array(
      'model'     => $model,
      'modelData' => $modelData,
      'path'      => isset($model->city) ? $model->city : ''
    ));
  }

  public function update($id, $model, $modelData)
  {
    $post = Yii::app()->request->getPost('TreeData');

    if( !empty($post) )
    {
      $modelData->id                  = $id;
      $modelData->country_id          = $model->country_id;
      $modelData->federal_district_id = $model->federal_district_id;
      $modelData->region_id           = $model->region_id;

      $modelData->attributes = $model->attributes;
      $modelData->attributes = $post;

      $this->performAjaxValidationForSeveralModels(array($modelData));

      $modelData->save();
    }
  }
}
?>