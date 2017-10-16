<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class FormController extends FController
{
  public function actionFormPartner()
  {
    $model = $this->getModel('FormPartner');
    if($this->performAjaxValidation($model) && $model->save())
    {
      echo json_encode([
        'status' => 'ok',
        'hideElements' => ['form-partner-body'],
        'showElements' => ['form-partner-success'],
      ]);
    }
  }

  /**
   * @param $class
   *
   * @return CActiveRecord
   */
  protected function getModel($class)
  {
    /** @var CActiveRecord $model */
    $model = new $class();
    $model->attributes = Yii::app()->request->getPost($class);

    return $model;
  }

  /**
   * @param CModel $model
   *
   * @return bool
   */
  protected function performAjaxValidation(CModel $model)
  {
    if( $model->validate() && !isset($_POST['ajax']) )
      return true;

    echo json_encode([
      'status' => 'ok',
      'validateErrors' => CActiveForm::validate($model, null, false),
    ]);
    Yii::app()->end();
  }
}