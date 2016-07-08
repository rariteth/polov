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

    return CHtml::listData(TagItem::model()->findAll($criteria), 'tag_id', 'tag');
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

  public function getTagProductIds($tagId)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'id';
    $criteria->addInCondition('id', $this->getTagItemIds($tagId));
    $criteria->addCondition('parent IS NULL');

    $ids = Yii::app()->db->commandBuilder->createFindCommand(Product::model()->tableName(), $criteria)->queryColumn();

    $ids = CMap::mergeArray($ids, $this->getTagModificationParentIds($tagId));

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