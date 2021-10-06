<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.extensions.promoCode.PromoCodeWidget');
Yii::import('backend.modules.order.models.Merchant');

class OrderController extends FController
{
  public $layout = 'lite';

  const AJAX_BLOCK_ID = 'ajax-basket-list';

  /**
   * @var OrderService
   */
  private $orderService;

  /**
   * @throws CException
   * @throws ErrorException
   */
  public function init()
  {
    parent::init();

    $logger = new \argilla\core\logger\Logger('order_errors.log');
    $this->orderService = new OrderService($this->basket);
    $this->orderService->paymentUrlOnThirdStep = true;
    $this->orderService->setLogger($logger);
  }

  /**
   * Действие объединяет 1-й и 2-й шаг корзины
   * для актвации в routes.php нужно перед orderFirstStep длобавить строку, вот так (orderFirstStep не коментировать):
   * 'orderOrder' => array('order/order', 'pattern' => 'order_first_step'),
   * 'orderFirstStep' => array('order/firstStep', 'pattern' => 'order_first_step'),
   * @throws CException
   */
  public function actionOrder()
  {
    $this->breadcrumbs = ['Ваша корзина'];

    $this->orderService->listenBasket();
    $form = $this->orderService->createForm();
    $this->orderService->listenOrderForm($form);

    $data = [
      'form' => $form,
      'deliveryJsonData' => json_encode($this->orderService->getDeliveryList($form)),
    ];

    $this->basket->ui->ajaxUrl = Yii::app()->createUrl('order/firstStep');
    $this->basket->ui->ajaxUpdate(self::AJAX_BLOCK_ID);

    $view = $this->basket->isEmpty() ? 'empty' : 'first_and_second';

    if( Yii::app()->request->isAjaxRequest )
      $this->renderPartial($view, $data);
    else
      $this->render($view, $data);
  }

  /**
   * @throws CException
   */
  public function actionFirstStep()
  {
    $this->breadcrumbs = ['Список позиций'];

    $this->orderService->listenBasket();

    $this->basket->ui->ajaxUrl = Yii::app()->createUrl('order/firstStep');
    $this->basket->ui->ajaxUpdate(self::AJAX_BLOCK_ID);

    $data = [];
    $view = $this->basket->isEmpty() ? 'empty' : 'first_step';
    if( Yii::app()->request->isAjaxRequest )
      $this->renderPartial($view, $data);
    else
      $this->render($view, $data);
  }

  /**
   * @throws CException
   * @throws ErrorException
   */
  public function actionSecondStep()
  {
    if( $this->basket->isEmpty() )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $form = $this->orderService->createForm();

    $pickpointManager = new \argilla\modules\remainder\components\PickpointManager();
    $this->orderService->setPickpointManager($pickpointManager);

    $form->getDeliveryForm()->model->delivery_type_id = \argilla\order\entity\Delivery::TYPE_SELF;
    $order = $this->orderService->listenOrderForm($form);

    $this->breadcrumbs = ['Ваши контакты'];

    $data = [
      'form' => $form,
      'order' => $order,
      'deliveryJsonData' => json_encode($this->orderService->getDeliveryList($form)),
      'selectedPickpoint' => $this->orderService->getSelectedPickpoint(),
      'pickPointList' => $this->orderService->getPickPointList(),
      'needWaitDelivery' => $pickpointManager->isNeedWaitDelivery(),
    ];

    $this->render('second_step', $data);
  }

  /**
   * @throws CException
   */
  public function actionThirdStep()
  {
    if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    if( !($orderId = Yii::app()->session['orderId']) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $orderRepository = new argilla\order\repository\OrderRepository();
    $order = $orderRepository->getOrderById($orderId);

    $paymentUrl = Yii::app()->session->get('paymentUrl');
    Yii::app()->session->remove('orderId');
    Yii::app()->session->remove('orderSuccess');
    Yii::app()->session->remove('paymentUrl');

    $this->breadcrumbs = ['Заказ оформлен'];
    
    // Генерация текстового письма
    //
    
    $connection = Yii::app()->db;

    $sql = "SELECT `value` FROM `settings` WHERE `id` = 1";
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();
    
    $email_to = $rows[0]['value'];
    
    $sql = "SELECT * FROM `order` WHERE `id` = " . $orderId;
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();
    
    $comment = '—';
    
    if ($rows[0]['comment'] != '') {
        $comment = $rows[0]['comment'];
    }
    
    $TXT = '';
    $TXT .= "[ID]:$orderId\r\n
[NAME]:" . $rows[0]['name'] . "\r\n
[EMAIL]:" . $rows[0]['email'] . "\r\n
[PHONE]:" . $rows[0]['phone'] . "\r\n
[DATE]:" . date('YmdHis', time()) . "\r\n
[CHANNEL]:Сайт\r\n
[SOURCE]:Polov.ru\r\n
[COMMENTS]:$comment";

    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/plain; charset=utf-8' . "\r\n";
    $headers .= 'From: polov.ru <noreply@polov.ru>';
    
    //mail($email_to, 'Текстовая информация о заказе #' . $orderid, $TXT, $headers);
    
    // XLS
    //
    
    $xls_products = array();
    $sql = "SELECT * FROM `order_product` WHERE `order_id` = " . $orderId;
    $dataReader = $connection->createCommand($sql)->query();
    $rows = $dataReader->readAll();
    
    file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/tmp_xls/xls.csv', 'Артикул;Номенклатура;Количество;Цена;Сумма' . "\n");
    //file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/tmp_xls/xls.csv', '');
    
    $i = 0;
    
    foreach ($rows as $key => $value) {
        
        $sql = 'SELECT `articul` FROM `product` WHERE `name` = "' . $value['name'] . '"';
        $dataReader = $connection->createCommand($sql)->query();
        $arows = $dataReader->readAll();
        
        $articul = $arows[0]['articul'];
        
        $xls_products[$i]['articul'] = $articul;
        
        $asql = 'SELECT `articul` FROM `order_product_history` WHERE `order_product_id` = ' . $value['id'];

        $adataReader = $connection->createCommand($asql)->query();
        $aarows = $adataReader->readAll();
        
        $xls_products[$i]['articul'] = $aarows[0]['articul'];
        
        $xls_products[$i]['name'] = $value['name'];
        $xls_products[$i]['count'] = $value['count'];
        $xls_products[$i]['price'] = $value['price'];
        $xls_products[$i]['sum'] = $value['sum'];
        
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/tmp_xls/xls.csv', implode(';', $xls_products[$i]) . "\n", FILE_APPEND);
        
        $i++;
    }

    $dsql = "SELECT `delivery_price` FROM `order_delivery` WHERE `order_id` = " . $orderId;
    $dataReader = $connection->createCommand($dsql)->query();
    $drows = $dataReader->readAll();
    
    file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/tmp_xls/xls.csv', '24;Услуга доставки;1;' . $drows[0]['delivery_price'] . ';' . $drows[0]['delivery_price'] . "\n", FILE_APPEND);
  
    include('./tmp_xls/converter.php') ;
 
    $EOL = "\r\n";
    $boundary     = "--".md5(uniqid(time()));
    
    $message = $TXT;
  
    $subject_text = 'Заголовок писима';
    $subject= '=?utf-8?B?' . base64_encode($subject_text) . '?=';

    $headers    = "MIME-Version: 1.0;$EOL";
    $headers   .= "Content-Type: multipart/mixed; boundary=\"$boundary\"$EOL";
    $headers   .= "From: polov.ru <noreply@polov.ru>\nReply-To: polov.ru <noreply@polov.ru>\n";

    $multipart  = "--$boundary$EOL";
    $multipart .= "Content-Type: text/plain; charset=utf-8$EOL";
    $multipart .= "Content-Transfer-Encoding: base64$EOL";
    $multipart .= $EOL;
    $multipart .= chunk_split(base64_encode($message));
    
    $multipart .=  "$EOL--$boundary$EOL";
    $multipart .= "Content-Type: application/octet-stream; name=\"xls.xls\"$EOL";
    $multipart .= "Content-Transfer-Encoding: base64$EOL";
    $multipart .= "Content-Disposition: attachment; filename=\"xls.xls\"$EOL";
    $multipart .= $EOL;
    $multipart .= chunk_split(base64_encode(file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/tmp_xls/xls.xls')));
    
    mail($email_to, 'XLS-информация о заказе #' . $orderId, $multipart, $headers);

    //

    $this->render('third_step', array(
      'orderId' => $orderId,
      'order' => $order,
      'username' => $order->getBuyer()->getName(),
      'paymentUrl' => $paymentUrl
    ));
  }
  
  public function actionPaymentSuccess()
  {
    $this->breadcrumbs = ['Заказ оплачен'];
    
    $this->render('payment_success', array());
  }
}
