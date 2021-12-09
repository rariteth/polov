<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers.behaviors
 */
class OrderBehavior extends CBehavior
{
  /**
   * Генерация текстового письма для 1С
   */
  public function createXlsFor1C($orderId)
  {
    if( !$model = Settings::model()->findByPk(1) )
      return;
    
    $email_to = $model->value;
    
    $repository = new argilla\order\repository\OrderRepository();
    $order = $repository->getOrderById($orderId);
    
    $TXT = "[ID]:".$order->getId()."\r\n
[NAME]:".$order->getBuyer()->getName()."\r\n
[EMAIL]:".$order->getBuyer()->getEmail()."\r\n
[PHONE]:".$order->getBuyer()->getPhone()."\r\n
[DATE]:".$order->createdAt->format('YmdHis')."\r\n
[CHANNEL]:Сайт\r\n
[SOURCE]:Polov.ru\r\n
[PAYMENT_METHOD]:".$this->getPaymentMethodFor1C($order->getPayment())."\r\n
[CURRENCY]: RUB \r\n
[ADDRESS]:".$order->getDelivery()->getAddress()."\r\n
[DELIVERY_METHOD]:".$this->getDeliveryMethodFor1C($order->getDelivery())."\r\n";
    
    $commets[] = !empty($order->getComment()) ? $order->getComment() : null;
    $commets[] = !empty(($payment = $this->getPaymentMethodFor1C($order->getPayment()))) ? "Оплата: {$payment}" : null;
    $commets[] = !empty(($delivery = $this->getDeliveryMethodFor1C($order->getDelivery()))) ? "Доставка: {$delivery}" : null;
    $commets[] = !empty(($address = $order->getDelivery()->getAddress())) ? "Адрес: {$address}" : null;
    
    array_filter($commets);
    
    $TXT .= "\r\n[COMMENTS]:".implode(', ', $commets);
    
    file_put_contents($_SERVER['DOCUMENT_ROOT'].'/tmp_xls/xls.csv', 'Артикул;Номенклатура;Количество;Цена;Сумма'."\n");
    
    foreach($order->getProducts() as $key => $product)
    {
      $xls_products = [
        'articul' => $product->getArticul(),
        'name' => $product->getName(),
        'count' => $product->getCount(),
        'price' => $product->getPrice(),
        'sum' => $product->getSum(),
      ];
      
      file_put_contents($_SERVER['DOCUMENT_ROOT'].'/tmp_xls/xls.csv', implode(';', $xls_products)."\n", FILE_APPEND);
    }
    
    if( $order->getDelivery() )
      file_put_contents($_SERVER['DOCUMENT_ROOT'].'/tmp_xls/xls.csv', '24;Услуга доставки;1;'.$order->getDelivery()->getPrice().';'.$order->getDelivery()->getPrice()."\n", FILE_APPEND);
    
    include('./tmp_xls/converter.php');
    
    $EOL = "\r\n";
    $boundary = "--".md5(uniqid(time()));
    
    $subject_text = 'XLS-информация о заказе #'.$order->getId();
    $subject = '=?utf-8?B?'.base64_encode($subject_text).'?=';
    
    $headers = "MIME-Version: 1.0;$EOL";
    $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"$EOL";
    $headers .= "From: polov.ru <noreply@polov.ru>\nReply-To: polov.ru <noreply@polov.ru>\n";
    
    $multipart = "--$boundary$EOL";
    $multipart .= "Content-Type: text/plain; charset=utf-8$EOL";
    $multipart .= "Content-Transfer-Encoding: base64$EOL";
    $multipart .= $EOL;
    $multipart .= chunk_split(base64_encode($TXT));
    
    $multipart .= "$EOL--$boundary$EOL";
    $multipart .= "Content-Type: application/octet-stream; name=\"xls.xls\"$EOL";
    $multipart .= "Content-Transfer-Encoding: base64$EOL";
    $multipart .= "Content-Disposition: attachment; filename=\"xls.xls\"$EOL";
    $multipart .= $EOL;
    $multipart .= chunk_split(base64_encode(file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tmp_xls/xls.xls')));
    
    mail($email_to, $subject, $multipart, $headers);
  }
  
  public function getPaymentMethodFor1C(\argilla\order\entity\Payment $payment)
  {
    $data = [
      1 => 'Наличная',
      2 => 'Безналичная',
      3 => 'Платежная карта',
      14 => 'Платежная карта',
    ];
    
    return isset($data[$payment->getTypeId()]) ? $data[$payment->getTypeId()] : null;
  }
  
  public function getDeliveryMethodFor1C(\argilla\order\entity\Delivery $delivery)
  {
    $data = [
      1 => 'Самовывоз (с нашего склада)',
      2 => 'Наша транспортная служба до клиента',
      3 => 'Наша транспортная служба до клиента',
      4 => 'Наша транспортная служба до перевозчика',
    ];
    
    return isset($data[$delivery->getTypeId()]) ? $data[$delivery->getTypeId()] : null;
  }
}