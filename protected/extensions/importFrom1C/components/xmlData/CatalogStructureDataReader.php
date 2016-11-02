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
  protected $groupInsertor;

  protected $parentSection;

  protected $section;

  protected $type;

  public function init()
  {
    $this->groupInsertor = $this->dbManager->createTmpGroupInsertor();
  }

  public function finish()
  {
    $this->groupInsertor->save(true);
  }


  /**
   * @param FilterXmlReader $reader
   */
  public function readingOfferParentSection($reader)
  {
    $items = $this->getGroup($reader);

    $this->parentSection = array(
      'id' => $items['id'],
      'name' => $items['name']
    );

    $this->groupInsertor->addAttributes($items);
    $this->groupInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingParentSection($reader)
  {
    $items = $this->getGroup($reader);

    $this->parentSection = array(
      'id' => $items['id'],
      'name' => $items['name']
    );

    $this->groupInsertor->addAttributes($items);
    $this->groupInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingSection($reader)
  {
    $group = $this->getGroup($reader);
    $group['parent'] = $this->parentSection['id'];

    $this->section = array(
      'id' => $group['id'],
      'name' => $group['name']
    );

    $this->groupInsertor->addAttributes($group);
    $this->groupInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingType($reader)
  {
    $group = $this->getGroup($reader);
    $group['parent'] = $this->section['id'];

    $this->type = array(
      'id' => $group['id'],
      'name' => $group['name']
    );

    $this->groupInsertor->addAttributes($group);
    $this->groupInsertor->save();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingSubType($reader)
  {
    $group = $this->getGroup($reader);
    $group['parent'] = $this->type['id'];

    $this->groupInsertor->addAttributes($group);
    $this->groupInsertor->save();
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