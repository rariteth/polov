<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class FormController extends FController
{
  public function actionFormPartner()
  {
    $model = $this->getModel('FormPartner');
    $model->type = FormPartner::TYPE_PARTNER;
    if($this->performAjaxValidation($model) && $model->save())
    {
      $vars = ['exceptedAttributes' => ['upload']];
      if($model->upload instanceof CUploadedFile) {
        $vars['fields']['Презентация'] = rtrim(Yii::app()->homeUrl, '/') . $model->file;
      }
      $this->notify($model, $vars);
      echo json_encode([
        'status' => 'ok',
        'hideElements' => ['form-partner-body'],
        'showElements' => ['form-partner-success'],
      ]);
    }
  }

  public function actionFormProvider()
  {
    $model = $this->getModel('FormPartner');
    $model->type = FormPartner::TYPE_PROVIDER;
    if($this->performAjaxValidation($model) && $model->save())
    {
      $this->notify($model);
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

  protected function notify(CModel $model, $vars = [])
  {
    Yii::app()->notification->send(get_class($model).'Backend', array_merge($vars, ['model' => $model]));
  }

  public function actionCity()
  {
    if(!empty(Yii::app()->request->getPost('city')) && !empty(Yii::app()->request->getPost('cityid'))){
      Yii::app()->location->setLocationByAddress(Yii::app()->request->getPost('city'));
    }
  }
}