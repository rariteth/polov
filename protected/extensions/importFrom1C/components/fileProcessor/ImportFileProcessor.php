<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.CatalogStructureDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.PropertyDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.ProductDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.UnitDataReader');
Yii::import('frontend.extensions.importFrom1C.components.xmlData.WarehouseDataReader');
/**
 * Class ImportFileProcessor
 */
class ImportFileProcessor extends AbstractFileProcessor
{
  /**
   * @var CatalogStructureDataReader
   */
  protected $catalogStructureDataReader;

  /**
   * @var PropertyDataReader
   */
  protected $propertyDataReader;

  /**
   * @var ProductDataReader
   */
  protected $productDataReader;

  /**
   * @var UnitDataReader
   */
  protected $unitDataReader;

  /**
   * @var WarehouseDataReader
   */
  protected $warehouseDataReader;

  protected function beforeReadData()
  {
    $this->catalogStructureDataReader = new CatalogStructureDataReader();
    $this->propertyDataReader = new PropertyDataReader();
    $this->productDataReader = new ProductDataReader();
    $this->unitDataReader = new UnitDataReader();
    $this->warehouseDataReader = new WarehouseDataReader();
  }

  protected function readData()
  {
    $this->reader->setFilters(array(
      new XmlFilter('КоммерческаяИнформация.Классификатор', array($this->catalogStructureDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Склады.Склад', array($this->warehouseDataReader, 'readingWarehouse')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Группы.Группа', array($this->catalogStructureDataReader, 'readingSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Группы.Группа.Группы.Группа', array($this->catalogStructureDataReader, 'readingType')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Группы.Группа.Группы.Группа.Группы.Группа', array($this->catalogStructureDataReader, 'readingSubType')),

      new XmlFilter('КоммерческаяИнформация.Классификатор', array($this->propertyDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство', array($this->propertyDataReader, 'readingProperty')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство.ВариантыЗначений.Справочник', array($this->propertyDataReader, 'readingVariant')),

      new XmlFilter('КоммерческаяИнформация.Классификатор.ЕдиницыИзмерения.ЕдиницаИзмерения', array($this->unitDataReader, 'readingUnit')),

      new XmlFilter('КоммерческаяИнформация.Каталог', array($this->productDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Каталог.Товары.Товар', array($this->productDataReader, 'readingProduct')),
    ));
  }

  protected function afterReadData()
  {
    $this->catalogStructureDataReader->finish();
    $this->productDataReader->finish();
    $this->propertyDataReader->finish();
    $this->unitDataReader->finish();
    $this->warehouseDataReader->finish();
  }
}