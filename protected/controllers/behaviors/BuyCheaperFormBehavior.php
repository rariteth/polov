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
  /**
   * @var FForm
   */
  protected $form;

  public function init()
  {
    $this->setBuyCheaperForm();
  }

  /**
   * @return FForm
   */
  public function getBuyCheaperForm()
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm('BuyCheaperForm', new BuyCheaper());
    }

    return $this->form;
  }

  public function setBuyCheaperForm()
  {
    if( Yii::app()->request->getPost('BuyCheaper') )
    {
      $form = $this->getBuyCheaperForm();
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

  public function setBuyCheaperFormProduct(Product $product)
  {
    /**
     * @var BuyCheaper $model
     */
    $model = $this->getBuyCheaperForm()->model;

    $model->name = $product->getHeader();
    $model->articul = $product->articul;
    $model->url = Yii::app()->controller->getCurrentAbsoluteUrl();
  }
}