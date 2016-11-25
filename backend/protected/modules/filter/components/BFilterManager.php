<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('backend.components.AssociationManager');
Yii::import('backend.modules.filter.models.BFilterModel');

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

  public function doAssociationBySourceModel(BActiveRecord $sourceModel, $destination)
  {
    $sourceModelName = get_class($sourceModel);
    $sourceId = $sourceModel->primaryKey;

    try
    {
      $this->transaction->beginTransaction();
      $filterList = $this->getFilterList($sourceModelName, $sourceId, $destination);
      $idList = $this->getIdListByFilterList($filterList);
      $this->associationManager->deleteAssociation($sourceModelName, $sourceId, $destination);
      $this->associationManager->doAssociationByModelName($sourceModelName, $sourceId, $destination, $idList);
      $this->transaction->commitTransaction();
    }
    catch(Exception $e)
    {
      throw $e;
    }
  }

  /**
   * @param $sourceModelName
   * @param $sourceId
   * @param $destination
   *
   * @return BFilterModel[]
   */
  protected function getFilterList($sourceModelName, $sourceId, $destination)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('source', $sourceModelName);
    $criteria->compare('source_id', $sourceId);
    $criteria->compare('destination', $destination);

    return BFilterModel::model()->findAll($criteria);
  }

  /**
   * @param BFilterModel[] $filterList
   *
   * @return array
   */
  protected function getIdListByFilterList($filterList)
  {
    $idList = [];

    foreach($filterList as $filter)
    {
      $this->mergeId($idList, $this->filterComponent->getPrimaryKeysList($filter->destination, $filter->getFilterAttributes()), intval($filter->exclude));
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
}