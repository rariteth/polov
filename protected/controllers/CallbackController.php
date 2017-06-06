<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class CallbackController extends FController
{
  public function actionIndex()
  {
    $this->callbackForm->ajaxValidation();

    if( $this->callbackForm->save() )
    {
      $lastProductsList = Yii::app()->controller->widget('FMenu', ['items' => $this->getLastProducts()], true);
      $this->callbackForm->sendNotificationBackend(['fields' => ['Просмотренныйе товары' => $lastProductsList]]);
      $callbackModel = $this->callbackForm->model;

      Yii::app()->eventManager->trigger(EventManager::CALLBACK_SAVE, $callbackModel);
      Yii::app()->attachEventHandler('onEndRequest', function(CEvent $event) use($callbackModel)  {
        Yii::app()->eventManager->trigger(EventManager::CALLBACK_AFTER_RENDER, $callbackModel);
      });

      $formMessage = $this->textBlockRegister(
        'Обратный звонок',
        '<div class="m7">Ваша заявка принята.</div><div>Наш менеджер свяжется с вами в ближайшее время.</div>',
        null
      );
      $this->callbackForm->responseSuccess($formMessage);
    }
  }

  public function filters()
  {
    return array('ajaxOnly + index');
  }

  private function getLastProducts()
  {
    $lastProducts = [];

    if( $this->getVisited()->count() > 0 )
    {
      foreach($this->getVisited()->getReverseItems() as $item)
      {
        $product = $item instanceof ProductOffer ? $item->product : $item;
        $lastProducts[] = [
          'label' => $product->getName(),
          'url' => $product->getUrl(true)
        ];
      }
    }

    return $lastProducts;
  }
}