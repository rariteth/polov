<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.PriceDataReader');
class PricesFileProcessor extends AbstractFileProcessor
{
  /**
   * @var PriceDataReader
   */
  protected $priceDataReader;

  protected function beforeReadData()
  {
    $this->priceDataReader = new PriceDataReader();
  }

  protected function readData()
  {
    $this->reader->setFilters(array(
      new XmlFilter('КоммерческаяИнформация.ПакетПредложений.Предложения.Предложение', array($this->priceDataReader, 'readingPrice')),
    ));
  }

  protected function afterReadData()
  {
    $this->priceDataReader->finish();
  }
}