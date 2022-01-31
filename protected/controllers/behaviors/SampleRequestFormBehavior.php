<?php
/**
* @author Alexey Tatarinov <tatarinov@shogo.ru>
* @link https://github.com/shogodev/argilla/
* @copyright Copyright &copy; 2003-2020 Shogo
* @license http://argilla.ru/LICENSE
*
* Пример подключения:
* public function behaviors()
* {
*   return CMap::mergeArray(parent::behaviors(), [
*     'questionFormBehavior' => array('class' => 'QuestionFormBehavior')
*   ]);
* }
*/
class SampleRequestFormBehavior extends SBehavior
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->setSampleRequestForm();
  }

  /**
   * @param string $template
   *
   * @return FForm
   */
  public function getSampleRequestForm($template = 'SampleRequestForm')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new SampleRequest(), $this->owner);
    }

    return $this->form;
  }

  public function setSampleRequestForm()
  {
    if( Yii::app()->request->getPost('SampleRequest') )
    {
      $form = $this->getSampleRequestForm();
      $form->ajaxValidation();
      $form->model->attachEventHandler('onBeforeSave', function ($event) {
        /** @var CActiveRecord $model */
        $model = $event->sender;

        if( $model->getTableSchema()->getColumn('url') )
          $model->url = Yii::app()->request->getUrlReferrer();
      });


      if( $form->save() )
      {
  
        $this->owner->createXlsFor1C($form->model, 'Запросить фото образца');
        
        $form->sendNotificationBackend();
        
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы запроса фото образца', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
    
  }
}