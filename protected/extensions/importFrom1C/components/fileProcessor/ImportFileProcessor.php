<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.XmlFilter');
Yii::import('frontend.extensions.importFrom1C.components.data.CatalogStructureDataReader');
Yii::import('frontend.extensions.importFrom1C.components.data.PropertyDataReader');
Yii::import('frontend.extensions.importFrom1C.components.data.ProductDataReader');
Yii::import('frontend.extensions.importFrom1C.components.data.UnitDataReader');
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

  protected function beforeReadData()
  {
    $this->catalogStructureDataReader = new CatalogStructureDataReader();
    $this->propertyDataReader = new PropertyDataReader();
    $this->productDataReader = new ProductDataReader();
    $this->unitDataReader = new UnitDataReader();
  }

  protected function readData()
  {
    $this->beforeReadData();

    $this->reader->setFilters(array(
      new XmlFilter('КоммерческаяИнформация.Классификатор', array($this->catalogStructureDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Группы.Группа', array($this->catalogStructureDataReader, 'readingSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Группы.Группа.Группы.Группа', array($this->catalogStructureDataReader, 'readingType')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Группы.Группа.Группы.Группа.Группы.Группа', array($this->catalogStructureDataReader, 'readingSubType')),

      new XmlFilter('КоммерческаяИнформация.Классификатор', array($this->propertyDataReader, 'readingParentSection')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство', array($this->propertyDataReader, 'readingProperty')),
      new XmlFilter('КоммерческаяИнформация.Классификатор.Свойства.Свойство.ВариантыЗначений.Справочник', array($this->propertyDataReader, 'readingVariant')),

      new XmlFilter('КоммерческаяИнформация.Классификатор.ЕдиницыИзмерения.ЕдиницаИзмерения', array($this->unitDataReader, 'readingUnit')),

      new XmlFilter('КоммерческаяИнформация.Каталог.Товары.Товар', array($this->productDataReader, 'readingProduct')),
    ));

    $this->afterReadData();
  }

  protected function afterReadData()
  {
    $this->catalogStructureDataReader->finish();
    $this->productDataReader->finish();
    $this->propertyDataReader->finish();
    $this->unitDataReader->finish();
  }
}