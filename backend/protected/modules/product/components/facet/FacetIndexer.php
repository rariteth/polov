<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.*');
Yii::import('backend.modules.product.components.facet.*');
Yii::import('backend.modules.product.components.facet.extended.*');
Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('backend.modules.product.models.BFacetedParameter');

/**
 * Class FacetIndexer
 */
class FacetIndexer extends CComponent
{
  public $indexTable = '{{faceted_search}}';

  public $modificationList = array();

  public $classFacetPropertyIterator = 'FacetPropertyIterator';

  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  /**
   * @var ManyRecordInserter
   */
  private $manyRecordInserter;

  private $chunkSize;

  private $transaction;

  public function __construct($chunkSize = 25000)
  {
    $this->transaction = new CurrentTransaction();
    $this->chunkSize = $chunkSize;
    $this->builder = Yii::app()->db->commandBuilder;
    $this->manyRecordInserter = new ManyRecordInserter($this->indexTable, $this->chunkSize, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
    $this->manyRecordInserter->attachEventHandler('onSave', array($this, 'onSaveRecords'));
  }

  public function reindexProducts(array $productIdList = null)
  {
    try
    {
      $this->transaction->beginTransaction();

      $this->clearIndexByProductIdList($productIdList);
      $this->index($productIdList);
      $this->manyRecordInserter->save(true);
      $this->transaction->commitTransaction();
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();

      throw $e;
    }
  }

  public function reindexAll()
  {
    $this->reindexProducts();
  }

  public function reindexByAttributes(array $productIdList = null, array $attributes)
  {
    try
    {
      $this->transaction->beginTransaction();

      $criteria = new CDbCriteria();

      if( !empty($attributes) )
        $criteria->addInCondition('param_id', $attributes);

      if( !empty($productIdList) )
        $criteria->addInCondition('product_id', $productIdList);

      $this->clearIndex($criteria);

      $this->index($productIdList, $attributes);
      $this->manyRecordInserter->save(true);
      $this->transaction->commitTransaction();
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();

      throw $e;
    }
  }

  public function clearIndexByParameterNameIdList(array $parameterNameIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('param_id', $parameterNameIdList);

    $this->clearIndex($criteria);
  }

  public function clearIndexByProductIdList(array $productIdList = null)
  {
    $criteria = new CDbCriteria();

    // Сбрасываем autoincrement для полной переиндексации
    if( empty($productIdList) )
      $this->resetAutoincrement();
    else
      $criteria->addInCondition('product_id', $productIdList);

    $this->clearIndex($criteria);
  }

  public function clearIndex(CDbCriteria $criteria = null)
  {
    $criteria = is_null($criteria) ? new CDbCriteria() : $criteria;

    $this->builder->createDeleteCommand($this->indexTable, $criteria)->execute();
  }

  public function onSaveRecords(CEvent $event)
  {
    $this->raiseEvent('onSaveRecords', $event);
  }

  protected function resetAutoincrement()
  {
    $command = $this->builder->createSqlCommand("ALTER TABLE {$this->indexTable} AUTO_INCREMENT = 1");
    $command->execute();
  }

  protected function index(array $productIdList = null, array $attributes = [])
  {
    $propertyList = BFacetedParameter::model()->getProperties();
    $parameterList = BFacetedParameter::model()->getParameters();

    if( !empty($attributes) )
    {
      $attributes = Arr::createWithSameKeys($attributes);
      foreach($propertyList as $key => $item)
      {
        if( !isset($attributes[$item]) )
          unset($propertyList[$key]);
      }

      foreach($parameterList as $key => $item)
      {
        if( !isset($attributes[$item]) )
          unset($parameterList[$key]);
      }
    }

    $this->indexByAttributes($productIdList, $propertyList, $parameterList);
  }

  protected function indexByAttributes(array $productIdList = null, $propertyList, $parameterList)
  {
    /**
     * @var FacetPropertyIterator $facetPropertyIterator
     */
    $facetPropertyIterator = new $this->classFacetPropertyIterator($propertyList, $this->chunkSize, $productIdList);
    $this->indexIterator($facetPropertyIterator);
    $this->indexIterator(new FacetModificationPropertyIterator($propertyList, $this->chunkSize, $productIdList));

    $this->indexIterator(new FacetParameterIterator($parameterList, $this->chunkSize, $productIdList));
    $this->indexIterator(new FacetOfferIterator($parameterList, $this->chunkSize, $productIdList));
  }

  protected function indexIterator(SqlIterator $iterator)
  {
    foreach($iterator as $attributes)
    {
      foreach($attributes as $attribute)
      {
        if( empty($attribute) )
          return;

        $this->manyRecordInserter->addAttributes($attribute);
      }

      $this->manyRecordInserter->save();
    }
  }
}
