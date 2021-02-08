<?php
/**
 * Пример подключения:
 * public function behaviors()
 * {
 *   return CMap::mergeArray(parent::behaviors(), [
 *     'quizFormBehavior' => array('class' => 'QuizFormBehavior')
 *   ]);
 * }
 */

namespace argilla\modules\quiz\components;

use argilla\modules\quiz\models\QuizForm;
use argilla\modules\quiz\QuizService;
use CActiveRecord;
use FForm;
use ResponseData;
use SBehavior;
use Yii;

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
  public function getQuizForm($template = 'frontend.modules.quiz.views.forms.QuizForm')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new QuizForm(), $this->owner);
    }

    return $this->form;
  }

  public function setQuizForm()
  {
    if( Yii::app()->request->getPost(\CHtml::modelName(QuizForm::class)) )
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

        Yii::app()->eventManager->triggerEndRequest(QuizService::EVENT_QUIZ_SAVE, $form->model);

        $responseData = new ResponseData();
        $responseData->addEvent('quizFromSubmit', [
          'result' => 'quizSentSuccess',
        ]);

        Yii::app()->response->json($responseData);
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы опрос', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}