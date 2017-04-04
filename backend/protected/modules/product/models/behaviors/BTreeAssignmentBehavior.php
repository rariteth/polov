<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.behaviors
 */

/**
 * Class BTreeAssignmentBehavior
 *
 * Поведение для задания родительских разделов у элементов каталога продукции
 * (для привязки секций к типам, коллекций к брендам и т.д.)
 *
 * Examples:
 * <pre>
 *
 * Привязка моделей BProductType к BProductSection
 *
 * models/BProductType.php
 *
 *
 * public function attributeLabels()
 * {
 *   return CMap::mergeArray(parent::attributeLabels(), array(
 *     'parentId' => 'Раздел',
 *   ));
 * }
 *
 * views/productType/_form.php:
 *
 * echo $form->structureListRow($model));
 *
 * views/productType/index.php
 *
 * array('name' => 'parentId', 'value' => '$data->parent ? $data->parent->name : null', 'filter' => CHtml::listData($model->getParents(), 'id', 'name')),
 *
 * </pre>
 *
 * @property BProductStructure $owner
 * @property BProductStructure $parent
 */
class BTreeAssignmentBehavior extends SActiveRecordBehavior
{
  /**
   * @var string
   */
  public $parentModel;

  /**
   * @var integer
   */
  protected $parentId;


  /**
   * @var BProductTreeAssignment
   */
  private $model;

  /**
   * @var string
   */
  private $rowName;

  /**
   * @var string
   */
  private $relationName;

  /**
   * @var string
   */
  private $ownerName;

  /**
   * @throws CHttpException
   */
  public function init()
  {
    if( !isset($this->parentModel) )
    {
      throw new CHttpException(500, 'Не задан атрибут parentModel');
    }

    $this->initAttributes();
    $this->attachRelations();
    $this->attachValidators();
    $this->attachEvents();
  }

  public function beforeSearch(CEvent $event)
  {
    /**
     * @var CDbCriteria $criteria
     */
    $criteria = $event->params['criteria'];
    $criteria->together = true;
    $criteria->with = array('parent');

    $criteria->compare('parent.id', $this->getParentId());

    return $criteria;
  }

  public function afterSave($event)
  {
    $model = $this->getModel();
    $model->dst_id = $event->sender->getParentId();
    $model->src_id = $event->sender->getPrimaryKey();

    return $model->save();
  }

  public function afterDelete($event)
  {
    $this->getModel()->delete();
  }

  /**
   * @param string $orderBy
   *
   * @return BProductStructure[]
   */
  public function getParents($orderBy = 'name')
  {
    $criteria = new CDbCriteria();

    /**
     * @var BProductStructure $model
     */
    $model = new $this->parentModel;

    if( !empty($orderBy) && $model->tableSchema->getColumn($orderBy) )
      $criteria->order = $model->getTableAlias(false, false).'.'.$orderBy;

    return $model->findAll($criteria);
  }

  /**
   * @param string $key
   * @param string $value
   * @param CDbCriteria|null $criteria
   *
   * @return array
   */
  public function getParentListData($key = 'id', $value = 'name', CDbCriteria $criteria = null)
  {
    /**
     * @var BProductStructure $model
     */
    $model = new $this->parentModel;

    return $model::listData($key, $value, $criteria);
  }

  public function getParentId()
  {
    if( is_null($this->parentId) )
    {
      $this->parentId = $this->getModel()->dst_id;
    }

    return $this->parentId;
  }

  private function initAttributes()
  {
    $this->ownerName = BProductStructure::getRelationName(get_class($this->owner));
    $this->relationName = BProductStructure::getRelationName($this->parentModel);
    $this->rowName = BProductStructure::getRowName($this->parentModel);
  }

  private function attachRelations()
  {
    $params = array(
      ':src' => $this->ownerName,
      ':dst' => $this->relationName,
    );

    $this->owner->getMetaData()->addRelation('treeAssignment', array(
      BActiveRecord::HAS_MANY, 'BProductTreeAssignment', 'src_id', 'on' => 'src=:src', 'params' => $params,
    ));

    $this->owner->getMetaData()->addRelation('parent', array(
      BActiveRecord::HAS_ONE, $this->parentModel, 'dst_id', 'on' => 'dst=:dst', 'through' => 'treeAssignment', 'params' => $params,
    ));
  }

  private function attachValidators()
  {
    $this->owner->getValidatorList()->add(
      CValidator::createValidator('CRequiredValidator', $this->owner, 'parentId')
    );
  }

  private function attachEvents()
  {
    $this->owner->attachEventHandler('onBeforeSearch', array($this, 'beforeSearch'));
  }

  /**
   * @return BProductTreeAssignment
   */
  private function getModel()
  {
    if( !isset($this->model) )
    {
      $attributes = array(
        'src' => $this->ownerName,
        'src_id' => $this->owner->getPrimaryKey(),
        'dst' => $this->relationName,
      );

      if( !$this->model = BProductTreeAssignment::model()->findByAttributes($attributes) )
      {
        $this->model = new BProductTreeAssignment();
        $this->model->setAttributes($attributes);
      }
    }

    return $this->model;
  }
}