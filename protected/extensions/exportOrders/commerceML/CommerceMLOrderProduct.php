<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CommerceMLOrderProduct implements IXmlDocument
{
  protected $productContainer;

  public function __construct(OrderProductContainer $productContainer)
  {
    $this->productContainer = $productContainer;
  }

  public function writeXml(XMLWriterComponent $writer)
  {
    $this->writeProduct($writer, $this->productContainer);
  }

  protected function writeProduct(XMLWriterComponent $writer, OrderProductContainer $product)
  {
    $writer->startElement('Товар');
    $writer->writeElements(XmlElementList::createByArray([
      'Ид' => $product->id,
      'ИдКаталога' => $product->catalogId,
      'Наименование' => $product->name,
    ]));
    $writer->writeRaw('<Единица><Код>796</Код><НаименованиеПолное>Штука</НаименованиеПолное></Единица>');
    $writer->writeElements(XmlElementList::createByArray([
      'ЦенаЗаЕдиницу' => $product->price,
      'Количество' => $product->count,
      'Сумма' => $product->sum
    ]));
    $this->writeProductProperties($writer, $product);
    $writer->endElement();
  }

  protected function writeProductProperties(XMLWriterComponent $writer, OrderProductContainer $product)
  {
    XmlHelper::writeGroupProperties($writer, [
      'ВидНоменклатуры' => $product->type,
      'ТипНоменклатуры' => $product->type,
      'Телефон' => '',
      'Емейл' => '',
      'Имя' => '',
    ]);
  }
}