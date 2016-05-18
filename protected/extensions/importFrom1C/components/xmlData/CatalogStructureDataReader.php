<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.AbstractDataReader');

class CatalogStructureDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $parentSectionInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $sectionInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $typeInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $subTypeInsertor;

  protected $parentSection;

  protected $section;

  protected $type;

  public function __construct()
  {
    parent::__construct();

    $this->parentSectionInsertor = $this->dbManager->createTmpParentSectionInsertor();
    $this->sectionInsertor = $this->dbManager->createTmpSectionInsertor();
    $this->typeInsertor = $this->dbManager->createTmpTypeInsertor();
    $this->subTypeInsertor = $this->dbManager->createTmpSubTypeInsertor();
  }

  public function finish()
  {
    $this->parentSectionInsertor->save(true);
    $this->sectionInsertor->save(true);
    $this->typeInsertor->save(true);
    $this->subTypeInsertor->save(true);
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingParentSection($reader)
  {
    $items = $this->getGroup($reader);

    $this->parentSection[$items['id']] = $items['name'];

    $this->parentSectionInsertor->addAttributes($items);
    $this->parentSectionInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingSection($reader)
  {
    $group = $this->getGroup($reader);
    $group['parent'] = key($this->parentSection);

    $this->section[$group['id']] = $group;

    $this->sectionInsertor->addAttributes($group);
    $this->sectionInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingType($reader)
  {
    $group = $this->getGroup($reader);
    $group['parent'] = key($this->section);

    $this->type[$group['id']] = $group;

    $this->typeInsertor->addAttributes($group);
    $this->typeInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingSubType($reader)
  {
    $group = $this->getGroup($reader);
    $group['parent'] = key($this->type);

    $this->subTypeInsertor->addAttributes($group);
    $this->subTypeInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   *
   * @return array
   */
  protected function getGroup($reader)
  {
    $items = $reader->extract(array(
      'id' => 'Ид',
      'name' => 'Наименование',
      'version' => 'НомерВерсии',
      'deleted' => 'ПометкаУдаления'
    ));

    return $items;
  }
}