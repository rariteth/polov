<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.AbstractDataReader');

class PropertyDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $propertyInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $variantInsertor;

  protected $currentProperty;

  protected $parentSectionId;

  public function __construct()
  {
    parent::__construct();

    $this->propertyInsertor = $this->dbManager->createTmpPropertyInsertor();
    $this->variantInsertor = $this->dbManager->createTmpVariantInsertor();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingProperty($reader)
  {
    $data = $reader->extract(array(
      'id' => 'Ид',
      'version' => 'НомерВерсии',
      'delete' => 'ПометкаУдаления',
      'name' => 'Наименование',
      'outside' => 'Внешний',
      'type' => 'ТипЗначений'
    ));

    $data['parent_section_id'] = $this->parentSectionId;

    $this->currentProperty = $data;

    $this->propertyInsertor->addAttributes($data, 'id');
    $this->propertyInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingVariant($reader)
  {
    $data = $reader->extract(array(
      'id' => 'ИдЗначения',
      'value' => 'Значение',
    ));

    $data['parent'] = $this->currentProperty['id'];

    $this->variantInsertor->addAttributes($data);
    $this->variantInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingParentSection($reader)
  {
    $items = $reader->extract(array(
      'id' => 'Ид',
      'name' => 'Наименование',
    ));

    $this->parentSectionId = $items['id'];
  }

  public function finish()
  {
    $this->propertyInsertor->save(true);
    $this->variantInsertor->save(true);
  }
}