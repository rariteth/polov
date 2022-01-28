<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class DumpFormController extends FController
{
  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), array(
      'FormBehavior' => array('class' => 'FormBehavior'),
    ));
  }
  
  public function actionIndex()
  {
    $form = static::getFormDump();
    
    $form->ajaxValidation();
    
    if( $dumpData = Yii::app()->request->getPost('dump') )
      $form->model->product_id = $dumpData['product_id'];
    
    if( $form->save() )
    {
      $form->sendNotificationBackend();
  
      $this->createXlsFor1C($form->model, 'Запрос наличие');
      
      $responseData = new ResponseData();
      $responseData->hideElement($form->id);
      $responseData->showElement($this->basket->ui->getDumpOrderUI()->successMessageId);
      $form->responseSuccess($responseData);
    }
  }
  
  public static function getFormDump()
  {
    $form = new FForm('DumpForm', new DumpForm());
    $form->action = Yii::app()->createUrl('dumpForm/index');
    
    return $form;
  }
  
  public function filters()
  {
    return array('ajaxOnly + index');
  }
  
}