<?php
/**
 * CToggleColumn class file.
 * @author Nikola Trifunovic <johonunu@gmail.com>
 * @link http://www.trifunovic.me/
 * @copyright Copyright &copy; 2012 Nikola Trifunovic
 * @license http://www.yiiframework.com/license/
 */
class ToggleAction extends CAction
{
  public function run($id, $attribute)
  {
    if( Yii::app()->request->isPostRequest )
    {
      /**
       * @var BActiveRecord $model
       */
      $model = $this->controller->loadModel($id);
      $value = ($model->$attribute == 0) ? 1 : 0;

      if( $model instanceof BProductStructure)
      {
        $model->{$attribute} = $value;
        $result = $model->update([$attribute]);
      }
      else
        $result = $model->updateByPk($id, [$attribute => $value]);
      //$result = $model->asa('nestedSetBehavior') ? $model->saveNode() : $model->save();

      if( !$result )
      {
        throw new CHttpException(400, strip_tags(CHtml::errorSummary($model, false)));
      }

      // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
      if( !isset(Yii::app()->request->isAjaxRequest) )
      {
        $this->controller->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
      }

      $this->checkReturnStatus($model, $attribute);
    }
    else
    {
      throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }
  }

  private function checkReturnStatus(CActiveRecord $model, $attribute)
  {
    $returnStatus = Yii::app()->request->getParam('returnStatus');
    if( $returnStatus && $returnStatus != 'false' )
    {
      $model->refresh();

      echo $model->$attribute ? 'on' : 'off';
    }
  }
}