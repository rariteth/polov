<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.OfferDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.OfferPropertyDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.CatalogStructureDataReader');
class OffersFileProcessor extends AbstractFileProcessor
{
  /**
   * @var CatalogStructureDataReader
   */
  protected $catalogStructureDataReader;

  /**
   * @var OfferDataReader
   */
  protected $offerDataReader;

  /**
   * @var OfferPropertyDataReader
   */
  protected $propertyDataReader;

  protected function beforeReadData()
  {
    $this->catalogStructureDataReader = new CatalogStructureDataReader();
    $this->offerDataReader = new OfferDataReader();
    $this->propertyDataReader = new OfferPropertyDataReader();
  }

  protected function readData()
  {
    $this->reader->setFilters(array(
      new XmlFilter('КоммерческаяИнформация.ПакетПредложений', array($this->catalogStructureDataReader, 'readingOfferParentSection')),
      new XmlFilter('КоммерческаяИнформация.ПакетПредложений', array($this->propertyDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.ПакетПредложений', array($this->offerDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство', array($this->propertyDataReader, 'readingProperty')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство.ВариантыЗначений.Справочник', array($this->propertyDataReader, 'readingVariant')),

      new XmlFilter('КоммерческаяИнформация.ПакетПредложений.Предложения.Предложение', array($this->offerDataReader, 'readingOffer'))
    ));
  }

  protected function afterReadData()
  {
    $this->catalogStructureDataReader->finish();
    $this->offerDataReader->finish();
    $this->propertyDataReader->finish();
  }
}