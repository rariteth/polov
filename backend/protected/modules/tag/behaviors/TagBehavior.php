<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример подключения
 *
 * 'tag' => array('class' => 'backend.modules.tag.behaviors.TagBehavior', 'group' => 'product'),
 */
Yii::import('backend.modules.tag.models.*');

/**
 * Class TagBehavior
 */
class TagBehavior extends CBehavior
{
  public $group;

  public $itemAttribute = 'id';

  protected $tagItemIds;

  /**
   * @return Tag[]
   */
  public function getTags()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('t.`group`', $this->group);
    $criteria->compare('item_id', $this->owner->{$this->itemAttribute});
    $criteria->with = array('tag');
    $criteria->order = 'tag.name';

    $filtered = array_filter(TagItem::model()->findAll($criteria), function (TagItem $tagItem) {
      return $tagItem->tag;
    });

    return CHtml::listData($filtered, 'tag_id', 'tag');
  }

  /**
   * @param $tagId
   *
   * @return array
   */
  public function getTagItemIds($tagId)
  {
    if( !isset($this->tagItemIds[$tagId]) )
    {
      $criteria = new CDbCriteria();
      $criteria->select = 'item_id';
      $criteria->compare('`group`', $this->group);
      $criteria->compare('tag_id', $tagId);

      $this->tagItemIds[$tagId] = Yii::app()->db->commandBuilder->createFindCommand(TagItem::model()->tableName(), $criteria)->queryColumn();
    }

    return $this->tagItemIds[$tagId];
  }

  public function getTagGroupedByType()
  {
    $tags = array();
    $join = array(
      'JOIN '.ProductAssignment::table().' AS a ON a.product_id = t.item_id AND `group` = :group',
      'JOIN '.Tag::model()->tableName().' AS tag ON tag.id = t.tag_id',
      'JOIN '.Product::table().' AS p ON a.product_id = p.id',
    );

    $criteria = new CDbCriteria();
    $criteria->select = 'a.type_id, tag.name, tag.id, tag.url';
    $criteria->index = 'a.type_id';
    $criteria->compare('a.visible', 1);
    $criteria->compare('p.visible', 1);
    $criteria->compare('tag.catalog_visible', 1);
    $criteria->compare('tag.visible', 1);
    $criteria->params[':group'] = $this->group;
    $criteria->join = implode(' ', $join);
    $result = Yii::app()->db->commandBuilder->createFindCommand(TagItem::model()->tableName(), $criteria)->queryAll();

    foreach($result as $value)
      $tags[$value['type_id']][] = $value;

    return $tags;
  }

  public function getTagBySection($sectionId)
  {
    $assignmentCriteria = new CDbCriteria();
    $assignmentCriteria->select = 'product_id';
    $assignmentCriteria->distinct = true;
    $assignmentCriteria->compare('t.section_id', $sectionId);

    $dao = new DaoAssignment();
    $itemIdList = array_keys(Arr::indexBy($dao->getAssignmentsRaw($assignmentCriteria), 'product_id'));

    $join = array(
      'JOIN '.Tag::model()->tableName().' AS tag ON tag.id = t.tag_id',
    );

    $tagItemCriteria = new CDbCriteria();
    $tagItemCriteria->select = 'tag_id';
    $tagItemCriteria->distinct = true;
    $tagItemCriteria->compare('tag.`group`', $this->group);
    $tagItemCriteria->addInCondition('item_id', $itemIdList);
    $tagItemCriteria->join = implode(' ', $join);
    $tagIdList = array_keys(Arr::indexBy(Yii::app()->db->commandBuilder->createFindCommand(TagItem::model()->tableName(), $tagItemCriteria)->queryAll(), 'tag_id'));

    $tagCriteria = new CDbCriteria();
    $tagCriteria->addInCondition('id', $tagIdList);

    return Tag::model()->findAll($tagCriteria);
  }

  public function getTagProductIds($tagId)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'id';
    $criteria->addInCondition('id', $this->getTagItemIds($tagId));
    $criteria->addCondition('parent IS NULL');

    $ids = Yii::app()->db->commandBuilder->createFindCommand(Product::model()->tableName(), $criteria)->queryColumn();
    return $ids;
  }

  public function getTagModificationIds($tagId)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'id';
    $criteria->addInCondition('id', $this->getTagItemIds($tagId));
    $criteria->addCondition('parent IS NOT NULL');

    return Yii::app()->db->commandBuilder->createFindCommand(Product::model()->tableName(), $criteria)->queryColumn();
  }

  public function getTagModificationParentIds($tagId)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'parent';
    $criteria->addInCondition('id', $this->getTagItemIds($tagId));

    return Yii::app()->db->commandBuilder->createFindCommand(Product::model()->tableName(), $criteria)->queryColumn();
  }
}