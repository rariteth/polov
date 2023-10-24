<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('backend.components.AssociationManager');
Yii::import('backend.modules.filter.models.FilterModel');

/**
 * Class BFilterManager
 */
class BFilterManager
{
  protected $associationManager;

  protected $filterComponent;

  protected $transaction;

  public function __construct()
  {
    $this->associationManager = new AssociationManager();
    $this->filterComponent = new BFilter();
    $this->transaction = new CurrentTransaction();
  }

  public function doAssociationBySourceModel(CActiveRecord $sourceModel, $destination)
  {
    $sourceModelName = get_class($sourceModel);
    $sourceId = $sourceModel->primaryKey;

    $this->doAssociationBySource($sourceModelName, $sourceId, $destination);
  }

  public function clearBySourceModel(CActiveRecord $sourceModel)
  {
    try
    {
      $sourceModelName = get_class($sourceModel);
      $sourceId = $sourceModel->primaryKey;

      /**
       * @var FilterModel[] $filters
       */
      $filters = FilterModel::model()->findAllByAttributes([
        'source' => $sourceModelName,
        'source_id' => $sourceId
      ]);

      foreach($filters as $filter)
      {
        $this->clearAssociationByFilterModel($filter);
        $filter->delete();
      }
    }
    catch(Exception $e)
    {
      throw $e;
    }
  }

  /**
   * @throws ReflectionException
   */
  public function refreshFilterAssociation()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'id, source, source_id, destination';
    $criteria->distinct = true;

    // Исключаем теги (другой принцип работы)
    $criteria->addNotInCondition('source', ['BTag']);

    /**
     * @var FilterModel[] $filters
     */
    $filters = FilterModel::model()->findAll($criteria);

    /** @var \argilla\core\process\ProgressProcess $processManager */
    $processManager = \argilla\core\process\ProgressProcess::getInstance('refreshBackendFilterList');
    $processManager->setProgressMaxValue(count($filters));
    $processManager->start();

    $this->transaction->beginTransaction();
    foreach($filters as $filter)
    {
      $this->doAssociationBySource($filter->source, $filter->source_id, $filter->destination);
      $processManager->setTextStatus('Обрабатывается '.$filter->id);
      $processManager->increaseProgress();
    }
    $this->transaction->commitTransaction();
    $processManager->finish();
  }

  public function refreshFilterTags()
  {
    Yii::import('backend.modules.tag.models.BTag');
    /**
     * @var BTag[] $tagList
     */
    $tagList = BTag::model()->findAll();

    foreach($tagList as $tag)
    {
      $tag->updateRelatedProducts($tag);
    }
  }

  public function clearAssociationByFilterModel(FilterModel $filter)
  {
    $this->associationManager->deleteAssociation($filter->source, $filter->source_id, $filter->destination);
  }

  public function getProductIdListBySourceModel(CModel $sourceModel)
  {
    $sourceModelName = get_class($sourceModel);
    $sourceId = $sourceModel->primaryKey;

    if( $filterList = $this->getFilterList($sourceModelName, $sourceId, 'BProduct') )
    {
        
      return $this->getIdListByFilterList($filterList);
    }

    return [];
  }


  /**
   * @param $sourceModelName
   * @param $sourceId
   * @param $destination
   *
   * @return FilterModel[]
   */
  public function getFilterList($sourceModelName, $sourceId, $destination)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('source', $sourceModelName);
    $criteria->compare('source_id', $sourceId);
    $criteria->compare('destination', $destination);

    return FilterModel::model()->findAll($criteria);
  }

  protected function doAssociationBySource($sourceModelName, $sourceId, $destination)
  {
    try
    {
      if( $filterList = $this->getFilterList($sourceModelName, $sourceId, $destination) )
      {
        $idList = $this->getIdListByFilterList($filterList);
        $this->transaction->beginTransaction();
        $this->associationManager->deleteAssociation($sourceModelName, $sourceId, $destination);
        $this->associationManager->doAssociationByModelName($sourceModelName, $sourceId, $destination, $idList);
        $this->transaction->commitTransaction();
      }
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
      throw $e;
    }
  }

  /**
   * @param FilterModel[] $filterList
   *
   * @return array
   */
  protected function getIdListByFilterList($filterList)
  {
    $idList = [];

    //собираем все id
    foreach($filterList as $filter)
    {
      if( !empty($filter->exclude) )
        continue;

      $this->mergeId($idList, $this->filterComponent->getPrimaryKeysList($filter->destination, $filter->getFilterAttributes()));
    }

    // удаляем исключения
    foreach($filterList as $filter)
    {
      if( empty($filter->exclude) )
        continue;

      $this->mergeId($idList, $this->filterComponent->getPrimaryKeysList($filter->destination, $filter->getFilterAttributes()), true);
    }

    return $idList;
  }

  protected function mergeId(&$list, $new, $delete = false)
  {
    foreach($new as $value)
    {
      if( !$delete )
        $list[$value] = $value;
      else
        unset($list[$value]);
    }
  }
    
    
  public function getListByFilterList($filterList)
  {
    $idList = [];

    //собираем все 
    foreach($filterList as $filter)
    {
      if( !empty($filter->exclude) )
        continue;

      $this->mergeId($idList, $filter->getFilterAttributes());
    }

    // удаляем исключения
    foreach($filterList as $filter)
    {
      if( empty($filter->exclude) )
        continue;

      $this->mergeId($idList, $filter->getFilterAttributes(), true);
    }

    return $idList;
  }
    
}