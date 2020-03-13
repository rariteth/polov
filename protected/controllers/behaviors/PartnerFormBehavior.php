<?php
/**
* @author Alexey Tatarinov <tatarinov@shogo.ru>
* @link https://github.com/shogodev/argilla/
* @copyright Copyright &copy; 2003-2019 Shogo
* @license http://argilla.ru/LICENSE
*
* Пример подключения:
* public function behaviors()
* {
*   return CMap::mergeArray(parent::behaviors(), array(
*     'partnerFormBehavior' => array('class' => 'PartnerFormBehavior')
*   ));
* }
*/
class PartnerFormBehavior extends SBehavior
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->setPartnerForm();
    $this->owner->attachEventHandler('onBeforeRender', [$this, 'setDefaultValue']);
  }

  /**
  * @return FForm
  * @throws CException
  */
  public function getPartnerForm()
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm('PartnerForm', new Partner(), $this->owner);
    }

    return $this->form;
  }

  public function setPartnerForm()
  {
    $form = $this->getPartnerForm();

    if( Yii::app()->request->getPost('Partner') )
    {
      $form->ajaxValidation();

      if( $form->save() )
      {
        $form->sendNotificationBackend();
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы партнерство', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }

  /**
  * В этом методе заполняем поля формы значениями по умолчанию
  * Пример:
  * $this->form->model->url = $this->owner->getCurrentAbsoluteUrl();
  *
  * @throws CException
  */
  public function setDefaultValue()
  {
    $this->form->model->url = $this->owner->getCurrentAbsoluteUrl();
  }
}