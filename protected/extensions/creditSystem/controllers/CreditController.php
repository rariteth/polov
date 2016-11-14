<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.creditSystem.components.base.CreditSystemFactory');
/**
 * Class CreditController
 */
class CreditController extends FController
{
  public function actionIndex($creditSystemType, $encryptedOrderId)
  {
    //echo Utils::encrypt('117');

    try
    {
      if( !($orderId = Utils::decrypt($encryptedOrderId)) )
        throw new RuntimeException('Не удалось найти id заказа');

      $factory = new CreditSystemFactory();
      $creditSystem = $factory->create($creditSystemType);
      $creditSystem->setOrder(new PayableOrder($orderId));
      $content = $creditSystem->render();
      $name = $creditSystem->getName();
    }
    catch(Exception $e)
    {
      $content = 'Ошибка: '.$e->getMessage();
      $name = '';
    }

    $this->render('frontend.extensions.creditSystem.view', ['name' => $name, 'content' => $content]);
  }
}