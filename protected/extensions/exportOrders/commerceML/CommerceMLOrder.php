<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.xml.AbstractXmlBuilder');
Yii::import('frontend.share.helpers.*');

class CommerceMLOrder extends AbstractXmlBuilder
{
  public $charset = self::UTF8;

  public $version = '2.08';

  public $alwaysForce = true;

  /**
   * @var OrdersDataProvider
   */
  protected $dataProvider;

  public function buildXml()
  {
    $this->xmlWriter->startDocument('1.0', $this->charset);

    $this->begin();

    foreach($this->dataProvider->orderData() as $orderContainer)
    {
      $documentData = new CommerceMLOrderDocument($orderContainer);
      $documentData->writeXml($this->xmlWriter);
    }

    $this->end();
  }

  protected function begin()
  {
    $this->xmlWriter->writeElement('КоммерческаяИнформация', null, [
      'ВерсияСхемы' => $this->version,
      'ДатаФормирования' => date("Y-m-d\TH:i:s"),
      'ФорматДаты' =>  'ДФ=yyyy-MM-dd; ДЛФ=DT',
      'ФорматВремени' => 'ДФ=ЧЧ:мм:сс; ДЛФ=T',
      'РазделительДатаВремя' => 'T',
      'ФорматСуммы' => 'ЧЦ=18; ЧДЦ=2; ЧРД=.',
      'ФорматКоличества' => 'ЧЦ=18; ЧДЦ=2; ЧРД=.'
    ], false);

/*    $this->xmlWriter->writeElement('КоммерческаяИнформация', null, array(
      'xmlns' => 'urn:1C.ru:commerceml_2',
      'ВерсияСхемы' => $this->version,
      'ДатаФормирования' => date("Y-m-d\TH:i:s")
    ), false);*/
  }

  protected function end()
  {
    $this->xmlWriter->endElement();
  }
}