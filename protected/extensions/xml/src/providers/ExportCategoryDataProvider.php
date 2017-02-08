<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class ExportCategoryDataProvider extends CComponent
{
  private $tree;

  public $criteria;

  /**
   * @return Generator
   */
  public function getData()
  {
    $criteria = new CDbCriteria();
    $criteria->distinct = true;
    $criteria->select = "
      a.partition_id, a.section_id, a.collection_id, a.category_id, a.type_id,
      section.bitrix_id as section_bitrix_id, section.name AS section_name,
      type.bitrix_id AS type_bitrix_id, type.name AS type_name,
      collection.bitrix_id AS collection_bitrix_id, collection.name AS collection_name
    ";
    $criteria->join = "
        LEFT JOIN {{product_partition}} AS partition ON partition.id = a.partition_id
        LEFT JOIN {{product_section}} AS section ON section.id = a.section_id
        LEFT JOIN {{product_type}} AS type ON type.id = a.type_id
        LEFT JOIN {{product_collection}} AS collection ON collection.id = a.collection_id
    ";
    $criteria->condition = 'partition.visible = 1 AND section.visible = 1 AND type.visible = 1 AND (collection.visible is null OR collection.visible = 1)';
    $criteria->group = 'a.product_id';
    $criteria->order = "a.partition_id, a.section_id, a.type_id, a.collection_id, partition.position, section.position, type.position, collection.position";

    if($this->criteria instanceof CDbCriteria)
      $criteria->mergeWith($this->criteria);

    $assignments = Yii::app()->getDb()->getCommandBuilder()->createFindCommand('{{product_assignment}}', $criteria, 'a')->queryAll();

    //Обходим полученные строки, и вкладываем section => type => collection
    foreach($assignments as $row)
    {
      if(!empty($row['section_id']) && empty($this->tree[$row['section_id']])) {
        $this->tree[$row['section_id']] = $row;
        $this->tree[$row['section_id']]['items'] = [];
      }

      $section = &$this->tree[$row['section_id']];
      if(!empty($row['type_id']) && empty($section['items'][$row['type_id']])) {
        $section['items'][$row['type_id']] = $row;
        $section['items'][$row['type_id']]['items'] = [];
      }

      $type = &$section['items'][$row['type_id']];
      if(!empty($row['collection_id']) && empty($type['items'][$row['collection_id']])) {
        $type['items'][$row['collection_id']] = $row;
      }
    }
    unset($section, $type);

    //Обходим дерево и выкидываем для каждой ноды XmlElement
    foreach($this->tree as $section)
    {
      yield $this->getElement($section, 'section');
      foreach($section['items'] as $type)
      {
        yield $this->getElement($type, 'type');
        foreach($type['items'] as $collection)
        {
          yield $this->getElement($collection, 'collection');
        }
      }
    }
  }

  /**
   * @param $arr
   * @param $element
   *
   * @return XmlElement
   */
  protected function getElement($arr, $element)
  {
    $name = $arr[$element . '_name'];

    if($element == 'collection') {
      $id = XmlHelper::getCategoryId($arr['section_id'], $arr['type_id'], $arr['collection_id'], $arr[$element . '_bitrix_id']);
      $parent = XmlHelper::getCategoryId($arr['section_id'], $arr['type_id'], 0, $arr['type_bitrix_id']);
    } elseif ($element == 'type') {
      $id = XmlHelper::getCategoryId($arr['section_id'], $arr['type_id'], 0, $arr[$element . '_bitrix_id']);
      $parent = XmlHelper::getCategoryId($arr['section_id'], 0, 0, $arr['section_bitrix_id']);
    } else {
      $id = XmlHelper::getCategoryId($arr['section_id'], 0, 0, $arr[$element . '_bitrix_id']);
      $parent = null;
    }

    $xmlElement = new XmlElement('category', $name, ['id' => $id]);
    if($parent)
      $xmlElement->setAttribute('parentId', $parent);

    return $xmlElement;
  }
}