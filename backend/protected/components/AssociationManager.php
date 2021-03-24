<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoAssociation');

class AssociationManager
{
  /**
   * @var DaoAssociation
   */
  private $daoAssociation;

  public function __construct()
  {
    $this->daoAssociation = new DaoAssociation();
  }

  /**
   * @param $sourceModelName
   * @param $sourceId
   * @param string $destinationModelName
   * @param $idList
   *
   * @internal param BActiveRecord $sourceModel
   */
  public function doAssociationByModelName($sourceModelName, $sourceId, $destinationModelName, $idList)
  {
    $sourceModel = $this->createModel($sourceModelName, $sourceId);
    $destinationModel = $this->createModel($destinationModelName);

    $this->doAssociation($sourceModelName, $sourceModel->getFrontendModelName(), $sourceId, $destinationModelName, $destinationModel->getFrontendModelName(), $idList);

    $this->raiseEventAfterAssociation($sourceModel, $destinationModelName, 1);
  }

  /**
   * @param $sourceModelName
   * @param $sourceId
   * @param $destinationModelName
   * @param $idList
   */
  public function deleteAssociationByModelName($sourceModelName, $sourceId, $destinationModelName = null, $idList = [])
  {
    $sourceModel = $this->createModel($sourceModelName, $sourceId);

    $this->deleteAssociation($sourceModelName, $sourceId, $destinationModelName, $idList);

    $this->raiseEventAfterAssociation($sourceModel, $destinationModelName, 0);
  }

  /**
   * @param $sourceModelName
   * @param $sourceFrontendModelName
   * @param $sourceId
   * @param $destinationModelName
   * @param $destinationFrontendModelName
   * @param $destinationIdList
   */
  public function doAssociation($sourceModelName, $sourceFrontendModelName, $sourceId,  $destinationModelName, $destinationFrontendModelName, $destinationIdList)
  {
    $insertor = $this->daoAssociation->createInsertor();
    foreach($destinationIdList as $destinationId)
    {
      $data = [
        'src' => $sourceModelName,
        'src_frontend' => $sourceFrontendModelName,
        'src_id' => $sourceId,
        'dst' => $destinationModelName,
        'dst_frontend' => $destinationFrontendModelName,
        'dst_id' => $destinationId,
      ];

      $insertor->addAttributes($data);
      $insertor->save();
    }

    $insertor->save(true);
  }

  public function deleteAssociation($sourceModelName, $sourceId, $destinationModelName = null, $destinationIdList = [])
  {
    $condition = [
      'src' => $sourceModelName,
      'src_id' => $sourceId,
    ];

    if( !empty($destinationModelName) )
      $condition['dst'] = $destinationModelName;

    if( !empty($destinationIdList) )
      $condition['dst_id'] = $destinationIdList;

    $this->daoAssociation->deleteAssociationByAttributes($condition);
  }

  public function deleteAssociationsByModel(CActiveRecord $model,  $deleteFrontend = false)
  {
    $className = get_class($model);
    $primaryKey = $model->primaryKey;

    return $this->deleteAssociationsByClassNameAndPk($className, $primaryKey, $deleteFrontend);
  }

  public function deleteAssociationsByClassNameAndPk($className, $primaryKey, $deleteFrontend = false)
  {
    $criteria = new CDbCriteria();
    $criteria->addColumnCondition([
      'src' => $className,
      'src_id' => $primaryKey,
    ]);

    $criteria->addColumnCondition([
      'dst' => $className,
      'dst_id' => $primaryKey,
    ], 'AND', 'OR');

    if($deleteFrontend)
    {
      $criteria->addColumnCondition([
        'src_frontend' => $className,
        'src_id' => $primaryKey,
      ], 'AND', 'OR');

      $criteria->addColumnCondition([
        'dst_frontend' => $className,
        'dst_id' => $primaryKey,
      ], 'AND', 'OR');
    }

    return $this->daoAssociation->deleteAssociationByCriteria($criteria);
  }

  /**
   * @param SActiveRecord|BackendActiveRecordTrait $sourceModel
   * @param $destination
   * @param integer $doAssociation 1 - привязка , 0 - удаление
   *
   * @throws CException
   */
  protected function raiseEventAfterAssociation(SActiveRecord $sourceModel, $destination, $doAssociation)
  {
    $components = $sourceModel->findEventsInBehaviors('onAfterAssociation');

    if( $sourceModel->hasEvent('onAfterAssociation') )
      $components[] = $sourceModel;

    if( empty($components) )
      return;

    $event = new AssociationEvent();
    $event->destination = $destination;
    $event->doneAssociation = $doAssociation;
    $event->deletedAssociation = !$doAssociation;
    foreach($components as $component)
    {
      if( !$component->hasEventHandler('onAfterAssociation') )
        $component->attachEventHandler('onAfterAssociation', array($component, 'onAfterAssociation'));

      $component->raiseEvent('onAfterAssociation', $event);
    }
  }

  /**
   * @param $modelName
   * @param null $pk
   *
   * @return BActiveRecord
   */
  protected function createModel($modelName, $pk = null)
  {
    $model = new $modelName;

    if( !is_null($pk) )
    {
      if( !($model = $model->findByPk($pk)) )
        throw new RuntimeException("Не удалсь найти модель $modelName с pk = $pk");
    }

    return $model;
  }
}