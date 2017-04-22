<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 * @property CDbCriteria $criteria
 */
class ProductList extends BaseList
{
  public $parameterNameModel = 'ProductParameterName';

  public $parameterModel = 'ProductParameter';

  public $sortingRange = array(
    'default_up' => 'dump DESC, IF(price=0, 1, 0), price ASC',
    'default_down' => 'dump DESC, IF(price=0, 1, 0), price DESC',
  );

  public $autoloadModifications = false;

  public $autoloadOffers = false;

  public $assignmentFields = ['section', 'type', 'category'];

  public $relations = [];

  /**
   * @var CDbCriteria
   */
  protected $parametersCriteria;

  public function init()
  {
    $this->criteria->compare('t.visible', 1);
    $this->criteria->addCondition('t.parent IS NULL');
    ProductAssignment::model()->addAssignmentCondition($this->criteria);

    $this->setOrder();
  }

  protected function afterFetchData($event)
  {
    $this->setImages();
    $this->setParameters();

    if( !empty($this->assignmentFields) )
      $this->setAssignments();

    /*    if( !empty($this->relations) )
        {
          foreach($this->relations as $relation)
            $this->setRelations($relation);
        }*/

    if( $this->autoloadModifications )
      $this->setModifications();

    if( $this->autoloadOffers )
      $this->setOffers();
  }

  protected function setParameters()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'param_id';
    $criteria->distinct = true;
    $criteria->addInCondition('product_id', $this->dataProvider->getKeys());

    $command = Yii::app()->db->commandBuilder->createFindCommand(ProductParameter::model()->tableName(), $criteria);
    $usedProductParameterIds = $command->queryColumn();
    $this->getParametersCriteria()->addInCondition('t.id', $usedProductParameterIds);

    $modelName = $this->parameterNameModel;
    $names = $modelName::model()->search($this->getParametersCriteria());
    $parameters = array();

    /**
     * @var $products Product[]
     */
    $products = $this->getDataProvider()->getData();
    foreach($products as $product)
    {
      $product->setParameters();

      foreach($names as $name)
      {
        $productParameterName = clone $name;
        $productParameterName->setProductId($product->id);
        $product->addParameter($productParameterName);
        $parameters[] = $productParameterName;
      }
    }

    $modelName = $this->parameterModel;
    $modelName::model()->setParameterValues($parameters);
  }

  protected function setAssignments()
  {
     $criteria = new CDbCriteria(array('select' => 'a.product_id'));
    $criteria->addInCondition('product_id', $this->dataProvider->getKeys(true));
    $productAssignments = ProductAssignment::model()->getAssignments($criteria);

    foreach($this->assignmentFields as $assignment)
    {
      $this->setAssignment($productAssignments, $assignment);
    }
  }

  protected function setAssignment($productAssignments, $modelName)
  {
    $models = array();
    $assignments = CHtml::listData($productAssignments, 'product_id', $modelName.'_id');
    $keys = array_unique(array_values($assignments));
    $records = $this->findRecords('id', 'Product'.ucfirst($modelName), $keys, new CDbCriteria(array('index' => 'id')));

    foreach($assignments as $product => $assignment)
    {
      $models[$product] = Arr::get($records, $assignment, null);
    }

    $this->setRecords($modelName, $models);
  }

  protected function setModifications()
  {
    /**
     * @var Product[] $productLinks
     */
    $productLinks = array();

    foreach($this->dataProvider->getData() as $product)
    {
      $productLinks[$product->id] = $product;
    }

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.parent', $this->dataProvider->getKeys());
    $modificationList = new ProductModificationList($criteria, null, false);

    foreach($modificationList->getDataProvider()->getData() as $modification)
    {
      $productLinks[$modification->parent]->addRelatedRecord('modifications', $modification, true);
    }
  }

  protected function setOffers()
  {
    $criteria = new CDbCriteria();
    $criteria->index = 'id';
    $criteria->addInCondition('product_id', $this->dataProvider->getKeys());

    $offers = ProductOffer::model()->findAll($criteria);
    $remainderManager = new RemainderManager();
    $remainderManager->setRemindersForOffers($offers);

    $groupedOffers = Arr::indexBy($offers, 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    /**
     * @var Product $product
     */
    foreach($this->dataProvider->getData() as $product)
    {
      $productOffers = Arr::get($groupedOffers, $product->id, array());
      $product->setOffers($productOffers);
      $product->setRemainderList($remainderManager->createRemainderListByOffers($product->getOffers(false)));
    }
  }

  protected function getParametersCriteria()
  {
    if( is_null($this->parametersCriteria) )
    {
      $prefix = $this->getTablePrefix();
      $parametersCriteria = new CDbCriteria();
      $parametersCriteria->addColumnCondition([$prefix.'.system' => 1]);

      $this->setParametersCriteria($parametersCriteria);
    }

    return $this->parametersCriteria;
  }

  protected function setParametersCriteria($parametersCriteria)
  {
    $this->parametersCriteria = $parametersCriteria;
  }
}