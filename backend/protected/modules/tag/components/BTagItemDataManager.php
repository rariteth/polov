<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SqlDataProviderFactory');
Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.share.components.dao.DaoProduct');

class BTagItemDataManager
{
  public function getDataProvider(BTag $tag)
  {
    $itemIdList = $this->getTagItemIdList($tag->id, $tag->group);

    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 't.id', $itemIdList, SqlHelper::INT_TYPE);

    $dataProviderFactory = new SqlDataProviderFactory();
    $pagination = new CPagination();
    $pagination->pageSize = 50;
    return $dataProviderFactory->create(DaoProduct::PRODUCT_TABLE, $criteria, ['pagination' => $pagination]);
  }

  protected function getTagItemIdList($tagId, $group)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'item_id';
    $criteria->compare('`group`', $group);
    $criteria->compare('tag_id', $tagId);

    return Yii::app()->db->commandBuilder->createFindCommand(TagItem::model()->tableName(), $criteria)->queryColumn();
  }
}