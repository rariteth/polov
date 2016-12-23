<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CommerceMLOrderDocument implements IXmlDocument
{
  /**
   * @var OrderContainer $order
   */
  protected $order;

  public function __construct(OrderContainer $order)
  {
    $this->order = $order;
  }

  public function writeXml(XMLWriterComponent $writer)
  {
    $writer->startElement('Документ');

    $writer->writeElements(XmlElementList::createByArray([
      'Ид' => $this->order->id,
      'Номер' => $this->order->number,
      'Дата' => $this->order->date,
      'ХозОперация' => $this->order->operation,
      'Роль' => $this->order->roleSeller,
      'Валюта' => $this->order->currency,
      'Курс' => $this->order->currencyIndex,
      'Сумма' => $this->order->sum,
    ]));

    $writer->writeElement('НомерВерсии', 1);
    $contractor = new CommerceMLContractor($this->order->getContractor());
    $contractor->writeXml($writer);

    $writer->writeElements(XmlElementList::createByArray([
      'Время' => $this->order->time,
      'Комментарий' => $this->order->comment,
    ]));

    $this->writeProducts($writer);
    $this->writerOrderProperties($writer);
    $writer->endElement();
  }

  protected function writeProducts(XMLWriterComponent $writer)
  {
    $writer->startElement('Товары');
    foreach($this->order->products as $product)
    {
      $product = new CommerceMLOrderProduct($product, $this->order->getContractor());
      $product->writeXml($writer);
    }
    foreach($this->order->gifts as $product)
    {
      $product = new CommerceMLOrderProduct($product, $this->order->getContractor());
      $product->writeXml($writer);
    }
    $writer->endElement();
  }

  protected function writerOrderProperties(XMLWriterComponent $writer)
  {
    $data = [
      'Метод оплаты' => $this->order->paymentType,
      'Метод оплаты ИД' => $this->order->paymentTypeId,
      'Заказ оплачен' => $this->order->idPayment,
      'Доставка разрешена' => $this->order->idDelivery,
      'Отменен' => $this->order->idCanceled,
      'Финальный статус' => $this->order->idFinished,

      'Статус заказа' => $this->order->status,
      'Статуса заказа ИД' => $this->order->statusId,
      'Дата изменения статуса' => $this->order->changeStatusDate,
      'Комментарии покупателя' => $this->order->userComment,
      'Сайт' => $this->order->site,
      'Комментарий покупателя' => $this->order->userComment,
      //'Код службы доставки' => $this->order->deliveryCode,
      'Адрес доставки' => $this->order->deliveryAddress
    ];

    if( !empty($this->order->deliveryType) )
      $data['Способ доставки'] = $this->order->deliveryType;

    if( $this->order->isFastOrder() )
    {
      unset($data['Метод оплаты'], $data['Метод оплаты ИД']);
      unset($data['Адрес доставки'], $data['Код службы доставки'], $data['Способ доставки']);
    }

    if( !empty($this->order->getPromoCode()) )
      $data['Купон'] = $this->order->getPromoCode();

    if( !empty($this->order->getOperatorCode()) )
      $data['Логин менеджера'] = $this->order->getOperatorCode();

    XmlHelper::writeGroupProperties($writer, $data);
  }
}