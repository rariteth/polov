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
class QuestionFormBehavior extends SBehavior
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->setQuestionForm();
  }

  /**
   * @param string $template
   *
   * @return FForm
   */
  public function getQuestionForm($template = 'QuestionForm')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new Question(), $this->owner);
    }

    return $this->form;
  }

  public function setQuestionForm()
  {
    if( Yii::app()->request->getPost('Question') )
    {
      $form = $this->getQuestionForm();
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
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы вопросы', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}