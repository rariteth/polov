<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.filter.components.BFilterManager');
Yii::import('backend.modules.product.models.*');
Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('backend.modules.tag.components.TagManager');

class TagFromFilterBehavior extends SActiveRecordBehavior
{
  /**
   * @var CurrentTransaction
   */
  private $transaction;

  public function init()
  {
    $this->transaction = new CurrentTransaction();
  }

  public function afterSave($event)
  {
    $this->updateRelatedProducts($event->sender);
  }

  public function updateRelatedProducts(BTag $tag)
  {
    $filterManager = new BFilterManager();

    if( !$filterManager->getFilterList(get_class($tag), $tag->id, 'BProduct') )
      return;

    $productIdList = $filterManager->getProductIdListBySourceModel($tag);
    $tagManager = new TagManager();

    try
    {
      $this->transaction->beginTransaction();
      $tagManager->clearTagItems($tag->id);
      $tagManager->bindByIdList($tag, $productIdList);
      $this->transaction->commitTransaction();
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
    }
  }

  public function afterDelete($event)
  {
    $filterManager = new BFilterManager();
    $filterManager->clearBySourceModel($event->sender);

    //Удалить фильтры
    //Удалить привязки
  }
}