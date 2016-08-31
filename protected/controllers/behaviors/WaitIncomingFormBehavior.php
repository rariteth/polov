<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения:
 * public function behaviors()
 * {
 *   return CMap::mergeArray(parent::behaviors(), array(
 *     'waitIncomingFormBehavior' => array('class' => 'WaitIncomingFormBehavior')
 *   ));
 * }
*/
class WaitIncomingFormBehavior extends SBehavior
{
  public function init()
  {
    $this->setWaitIncomingForm();
  }

  /**
   * @return FForm
   */
  public function getWaitIncomingForm()
  {
    return new FForm('WaitIncomingForm', new WaitIncoming());
  }

  public function setWaitIncomingForm()
  {
    $form = $this->getWaitIncomingForm();

    if( Yii::app()->request->getPost('WaitIncoming') )
    {
      Yii::app()->setController($this->owner);
      $form->ajaxValidation();

      if( $form->save() )
      {
        $form->sendNotificationBackend();
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы ждут поступления', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}