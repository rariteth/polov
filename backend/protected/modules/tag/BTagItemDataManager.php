<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BTagItemDataManager
{
  public function getDataByTag(BTag $tag)
  {
    $itemIdList = $this->getTagItemIdList($tag->id, $tag->group);
    return $this->getDataByGroup($tag->group, $itemIdList);
  }

  public function getDataByGroup($group, $itemIdList)
  {
    switch($group)
    {
      case 'product':
        return $this->getProductData($itemIdList);
      break;
    }
  }

  protected function getTagItemIdList($tagId, $group)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'item_id';
    $criteria->compare('`group`', $group);
    $criteria->compare('tag_id', $tagId);

    return Yii::app()->db->commandBuilder->createFindCommand(TagItem::model()->tableName(), $criteria)->queryColumn();
  }

  protected function getProductData(array $idList)
  {
    $daoProduct = new DaoProductBehavior();
    $daoProduct->init();

    return $daoProduct->getProductsByAttributes(array('id' => $idList));
  }
}