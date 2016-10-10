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
 *     'buyCheaperFormBehavior' => array('class' => 'BuyCheaperFormBehavior')
 *   ));
 * }
*/
class BuyCheaperFormBehavior extends SBehavior
{
  public function init()
  {
    $this->setBuyCheaperForm();
  }

  /**
   * @return FForm
   */
  public function getBuyCheaperForm()
  {
    return new FForm('BuyCheaperForm', new BuyCheaper());
  }

  public function setBuyCheaperForm()
  {
    $form = $this->getBuyCheaperForm();

    if( Yii::app()->request->getPost('BuyCheaper') )
    {
      Yii::app()->setController($this->owner);
      $form->ajaxValidation();

      if( $form->save() )
      {
        $form->sendNotificationBackend();
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы купить дешевле', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}