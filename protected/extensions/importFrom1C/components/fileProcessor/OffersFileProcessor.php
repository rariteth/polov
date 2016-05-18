<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.OfferDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.PropertyDataReader');
class OffersFileProcessor extends AbstractFileProcessor
{
  /**
   * @var OfferDataReader
   */
  protected $offerDataReader;

  /**
   * @var PropertyDataReader
   */
  protected $propertyDataReader;

  protected function beforeReadData()
  {
    $this->offerDataReader = new OfferDataReader();
    $this->propertyDataReader = new PropertyDataReader();
  }

  protected function readData()
  {
    $this->reader->setFilters(array(

      new XmlFilter('КоммерческаяИнформация.Классификатор', array($this->propertyDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство', array($this->propertyDataReader, 'readingProperty')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство.ВариантыЗначений.Справочник', array($this->propertyDataReader, 'readingVariant')),

      new XmlFilter('КоммерческаяИнформация.ПакетПредложений.Предложения.Предложение', array($this->offerDataReader, 'readingOffer'))
    ));
  }

  protected function afterReadData()
  {
    $this->offerDataReader->finish();
    $this->propertyDataReader->finish();
  }
}