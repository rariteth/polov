<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property BaseXmlWriter $writer
 */
class AdmitadXmlBuilder extends BaseXmlBuilder
{
  /** @var  array */
  public $orders;

  public function buildXml()
  {
    $this->writer->openMemory();
    $this->writer->setIndent(true);
    $this->writer->startElement('Payments');
    $this->writer->writeAttributes(['xmlns' => 'http://admitad.com/payments-revision']);

    foreach($this->orders as $order)
    {
      $this->writer->startElement('Payment');

      $this->writer->writeElement('OrderId', $order->id);
      $this->writer->writeElement('Status', $order->status_id == 10 ? 1 : 2);
      $this->writer->writeElement('OrderAmount', $order->sum);
      if(!empty($order->order_comment))
        $this->writer->writeElement('Comment', $order->order_comment);

      $this->writer->endElement();
    }

    $this->writer->endElement();
    $this->saveToFile($this->writer->outputMemory(true));
  }
}