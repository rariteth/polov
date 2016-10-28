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

  protected $contractor;

  public function __construct(OrderProductContainer $productContainer, Contractor $contractor)
  {
    $this->productContainer = $productContainer;
    $this->contractor = $contractor;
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

    $writer->startElement('Единица');
    $writer->writeElement('Код', 796);
    $writer->writeElement('НаименованиеПолное', 'Штука');
    $writer->endElement();


    $writer->writeElements(XmlElementList::createByArray([
      'Коэффициент' => 1,
      'ЦенаЗаЕдиницу' => PriceHelper::toDecimal($product->price),
      'Количество' => PriceHelper::toDecimal($product->count),
      'Сумма' => PriceHelper::toDecimal($product->sum),
    ]));

    $this->writeProductProperties($writer, $product);

    $writer->endElement();
  }

  protected function writeProductProperties(XMLWriterComponent $writer, OrderProductContainer $product)
  {
    XmlHelper::writeGroupProperties($writer, [
      'ВидНоменклатуры' => $product->type,
      'ТипНоменклатуры' => $product->type,
      'Телефон' => $this->contractor->phone,
      'Емейл' => $this->contractor->email,
      'Имя' => $this->contractor->fullName,
    ]);
  }
}