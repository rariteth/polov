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

      
    $connection = Yii::app()->db;
    
    $sql = "SELECT `value` FROM `settings` WHERE `id` = 2";
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();    
    
    $email_to = $rows[0]['value'];
    
    $sql = "SELECT * FROM `callback` ORDER BY `id` DESC LIMIT 1";
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();
    
    $comment = '';
    
    if ($rows[0]['content'] != '') {
        $comment = $rows[0]['content'];
    }
    
    $TXT = '';
    $TXT .= "[TYPE]:Обратный звонок<br />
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

      Yii::app()->eventManager->trigger(EventManager::CALLBACK_SAVE, $callbackModel);
      Yii::app()->eventManager->triggerEndRequest(EventManager::CALLBACK_AFTER_RENDER, $callbackModel);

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