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

    $this->writeAgents($writer);

    $writer->writeElements(XmlElementList::createByArray([
      'Время' => $this->order->time,
      'Комментарий' => $this->order->comment,
    ]));

    $this->writeProducts($writer);
    $this->writerOrderProperties($writer);
    $writer->endElement();
  }

  protected function writeAgents(XMLWriterComponent $writer)
  {
    $writer->startElement('Контрагенты');
    $writer->startElement('Контрагент');
    $writer->writeElement(new XmlElement('Ид', $this->order->userId));
    $writer->writeElement(new XmlElement('Наименование', $this->order->name));
    $writer->writeElement(new XmlElement('ПолноеНаименование', $this->order->name));
    $this->writeAgentAddress($writer);
    $this->writeAgentContacts($writer);
    $writer->writeElement(new XmlElement('Роль', $this->order->roleBuyer));
    $writer->endElement();
    $writer->endElement();
  }

  protected function writeAgentAddress(XMLWriterComponent $writer)
  {
    $writer->startElement('АдресРегистрации');
    $writer->writeElement(new XmlElement('Представление', $this->order->address));
    $writer->endElement();
  }

  protected function writeAgentContacts(XMLWriterComponent $writer)
  {
    $writer->startElement('Контакты');
    $this->writePhone($writer);
    $this->writeEmail($writer);
    $writer->endElement();
  }

  protected function writePhone(XMLWriterComponent $writer)
  {
    if( empty($this->order->phone) )
      return;

    $writer->startElement('Контакт');
    $writer->writeElements(XmlElementList::createByArray([
      'Тип' => 'Телефон',
      'Значение' => $this->order->phone
    ]));
    $writer->endElement();
  }

  protected function writeEmail(XMLWriterComponent $writer)
  {
    if( empty($this->order->email) )
      return;

    $writer->startElement('Контакт');
    $writer->writeElements(XmlElementList::createByArray([
      'Тип' => 'Почта',
      'Значение' => $this->order->email
    ]));
    $writer->endElement();
  }

  protected function writeProducts(XMLWriterComponent $writer)
  {
    $writer->startElement('Товары');
    foreach($this->order->products as $product)
    {
      $product = new CommerceMLOrderProduct($product);
      $product->writeXml($writer);
    }
    $writer->endElement();
  }

  protected function writerOrderProperties(XMLWriterComponent $writer)
  {

    $data = [
      'Метод оплаты' => $this->order->paymentType,
      'Метод оплаты ИД' => $this->order->paymentTypeId,
      'Способ доставки' => $this->order->deliveryType,

      'Заказ оплачен' =>  $this->order->idPayment,
      'Доставка разрешена' => $this->order->idDelivery,
      'Отменен' => $this->order->idCanceled,
      'Финальный статус' => $this->order->idFinished,

      'Статус заказа' => $this->order->status,
      'Статуса заказа ИД' => $this->order->statusId,
      'Дата изменения статуса' => $this->order->changeStatusDate,
      'Комментарий покупателя' => $this->order->userComment,
      'Сайт' => $this->order->site,
      //'Код службы доставки' => $this->order->deliveryCode,
      'Адрес доставки' => $this->order->deliveryAddress
    ];

    if( $this->order->isFastOrder() )
    {
      unset($data['Метод оплаты'], $data['Метод оплаты ИД']);
      unset($data['Адрес доставки'], $data['Код службы доставки'], $data['Способ доставки']);
    }

    XmlHelper::writeGroupProperties($writer, $data);
  }
}