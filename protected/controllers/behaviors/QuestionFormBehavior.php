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
    $connection = Yii::app()->db;
    
    $sql = "SELECT `value` FROM `settings` WHERE `id` = 2";
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();    
    
    $email_to = $rows[0]['value'];
    
    $sql = "SELECT * FROM `question_form` ORDER BY `id` DESC LIMIT 1";
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();
    
    $comment = '';
    
    if ($rows[0]['question'] != '') {
        $comment = $rows[0]['question'];
    }
    
    $TXT = '';
    $TXT .= "[TYPE]:" . $rows[0]["category"] . "<br />
[NAME]:" . $rows[0]["name"] . "<br />
[EMAIL]:" . $rows[0]["email"] . "<br />
[PHONE]:" . $rows[0]["phone"] . "<br />
[DATE]:" . date("YmdHis", time()) . "<br />
[TOPIC]:<br />
[BODY]:" . $comment . "<br />
[ROISTAT_ID]:2746582495<br />
[CHANNEL]:Сайт<br />
[SOURCE]:Polov.ru<br />";
    
    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
    $headers .= 'From: polov.ru <noreply@polov.ru>';
    
    mail($email_to, 'Текстовая информация о заказе услуги #' . $rows[0]['id'], $TXT, $headers);           
        
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы вопросы', '<div class="m7">Данные успешно отправлены</div>', null)
        );     
      }

      Yii::app()->end();
    }
    
  }
}