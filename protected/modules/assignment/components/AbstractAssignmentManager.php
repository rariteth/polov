<?php

namespace argilla\modules\assignment\components;

use argilla\modules\assignment\components\AssignmentFilter;
use argilla\modules\assignment\models\Assignment;
use Yii, Arr;

abstract class AbstractAssignmentManager
{
  public $structureChain = ['section', 'type', 'category'];

  protected $modelName;

  protected $assignmentFilter;

  public function __construct()
  {
    $this->assignmentFilter = new AssignmentFilter($this->structureChain);
    $this->modelName = $this->getModelName();
  }

  protected abstract function getModelName();

  protected function findByProductModel(\Product $product)
  {
    $set = array_combine($this->structureChain, $this->structureChain);

    if( $model = $this->getAssignmentByAttributes($this->getAttributesByProductModel($set, $product)) )
      return $model;

    foreach(array_reverse($this->structureChain) as $element)
    {
      $set[$element] = 0;

      if( $model = $this->getAssignmentByAttributes($this->getAttributesByProductModel($set, $product)) )
        return $model;
    }

    /*    if( empty($menu) && !empty($product->category) )
        {
          $menu = $this->getByAttributes([
              'section' => 0,
              'type' => 0,
              'category' => $product->category->id]
          );
        }*/

    return null;
  }

  /**
   * @param array $models
   *
   * @return \BActiveRecord|\CActiveRecord|null|\SActiveRecord
   */
  protected function findByModels(array $models)
  {
    $set = array_combine($this->structureChain, $this->structureChain);

    if( $model = $this->getAssignmentByAttributes($this->getAttributesBySet($set, $models)) )
      return $model;

    foreach(array_reverse($this->structureChain) as $element)
    {
      $set[$element] = 0;

      if( $model = $this->getAssignmentByAttributes($this->getAttributesBySet($set, $models)) )
        return $model;
    }

    /*    if( empty($menu) && !empty($product->category) )
        {
          $menu = $this->getByAttributes([
              'section' => 0,
              'type' => 0,
              'category' => $product->category->id]
          );
        }*/

    return null;
  }

  private function getAttributesBySet(array $set, array $models)
  {
    $data = [];
    foreach($set as $element => $value)
    {
      if( $value == "0" )
      {
        $data[$element] = 0;
        continue;
      }

      if( $model = Arr::findClass($models, \AssignmentHelper::typeToModel($element)) )
        $data[$element] = $model->id;
    }

    return $data;
  }

  private function getAttributesByProductModel(array $set, \Product $product)
  {
    $data = [];
    foreach($set as $element => $value)
    {
      if( empty($value) )
      {
        $data[$element] = 0;
        continue;
      }

      if( isset($product->{$element}) && !empty($product->{$element}) )
        $data[$element] = $product->{$element}->id;
      else
        $data[$element] = 0;
    }

    return $data;
  }

  private function getAssignmentByAttributes($filterAttributes)
  {
    $this->assignmentFilter->setValues($filterAttributes);
    $criteria = $this->assignmentFilter->getAssignmentCriteria();
    $criteria->compare('model', $this->modelName);

    $assignmentModel = Assignment::model()->find($criteria);
    $model = $this->modelName::model()->findByPk(Arr::get($assignmentModel, 'primary_key'));

    return $model;
  }
}