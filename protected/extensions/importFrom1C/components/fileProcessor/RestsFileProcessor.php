<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.RestsDataReader');
class RestsFileProcessor extends AbstractFileProcessor
{
  /**
   * @var RestsDataReader $restsDataReader
   */
  protected $restsDataReader;

  protected function beforeReadData()
  {
    $this->restsDataReader = new RestsDataReader();
  }

  protected function readData()
  {
    $this->reader->setFilters(array(
      new XmlFilter('КоммерческаяИнформация.ПакетПредложений.Предложения.Предложение', array($this->restsDataReader, 'readingOffer')),
    ));
  }

  protected function afterReadData()
  {
    $this->restsDataReader->finish();
  }
}