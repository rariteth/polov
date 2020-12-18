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
*     'quizFormBehavior' => array('class' => 'QuizFormBehavior')
*   ]);
* }
*/
class QuizFormBehavior extends SBehavior
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->setQuizForm();
  }

  /**
  * @param string $template
  *
  * @return FForm
  */
  public function getQuizForm($template = 'QuizForm')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new Quiz(), $this->owner);
    }

    return $this->form;
  }

  public function setQuizForm()
  {
    if( Yii::app()->request->getPost('Quiz') )
    {
      $form = $this->getQuizForm();
      $form->ajaxValidation();
      $form->model->attachEventHandler('onBeforeSave', function ($event) {
        /** @var CActiveRecord $model */
        $model = $event->sender;
        if( $model->getTableSchema()->getColumn('url') )
          $model->url = Yii::app()->request->getUrlReferrer();
      });

      if( $form->save() )
      {
        $form->sendNotificationBackend();

        $responseData = new ResponseData();
        $responseData->call('quizSend', []);

        Yii::app()->response->json($responseData);
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы опрос', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}