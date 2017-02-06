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
    $filterManager = new BFilterManager();

    if( !$filterManager->getFilterList(get_class($event->sender), $event->sender->id, 'BProduct') )
      return;

    $productIdList = $filterManager->getProductIdListBySourceModel($event->sender);
    $tagManager = new TagManager();

    try
    {
      $this->transaction->beginTransaction();
      $tagManager->clearTagItems($event->sender->id);
      $tagManager->bindByIdList($event->sender, $productIdList);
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