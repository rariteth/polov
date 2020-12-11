<?php
/**
* Пример подключения:
* public function behaviors()
* {
*   return CMap::mergeArray(parent::behaviors(), [
*     'contactFormBehavior' => array('class' => 'ContactFormBehavior')
*   ]);
* }
*/
class ContactFormBehavior extends SBehavior
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->setContactForm();
  }

  /**
   * @param string $template
   *
   * @return FForm
   */
  public function getContactForm($template = 'ContactForm')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new ContactForm(), $this->owner);
    }

    return $this->form;
  }

  public function setContactForm()
  {
    if( Yii::app()->request->getPost('ContactForm') )
    {
      $form = $this->getContactForm();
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