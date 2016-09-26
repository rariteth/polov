<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.OrderDataReader');
class OrdersFileProcessor extends AbstractFileProcessor
{
  /**
   * @var OrderDataReader $orderDataReader
   */
  protected $orderDataReader;

  protected function beforeReadData()
  {
    $this->orderDataReader = new OrderDataReader($this->logger);
  }

  protected function readData()
  {
    $this->reader->setFilters([
      new XmlFilter('КоммерческаяИнформация.Документ', array($this->orderDataReader, 'readingOrder')),
    ]);
  }

  protected function afterReadData()
  {
    $this->orderDataReader->finish();
  }
}