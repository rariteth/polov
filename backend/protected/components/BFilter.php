<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class BFilter
 */
class BFilter
{
  public function createFilterModel($modelName, $attributes = null)
  {
    if( is_null($attributes) )
      $attributes = Yii::app()->request->getQuery(CHtml::modelName($modelName), []);

    return $this->createModel($modelName, $attributes);
  }

  public function getPrimaryKeysList($modelName, $attributes = null)
  {
    /**
     * @var BActiveRecord $model
     */
    $model = $this->createModel($modelName, $attributes);
    $pk = $model->metaData->tableSchema->primaryKey;
    $criteria = $model->getFinalSearchCriteria();
    $criteria->select = 't.'.$pk;

    if( $model instanceof BProduct )
      $criteria->join = "JOIN ".BProductAssignment::model()->tableName()." AS assignment ON assignment.product_id = t.id {$criteria->join}";

    $command = Yii::app()->db->schema->commandBuilder->createFindCommand($model->tableName(), $criteria);

    return Arr::createWithSameKeys($command->queryColumn());
  }

  protected function createModel($modelName, $attributes)
  {
    /**
     * @var BActiveRecord $model
     */
    $model = new $modelName('search');
    $model->unsetAttributes();

    foreach($attributes as $attribute => $value)
    {
      try
      {
        $methodName = 'set'.ucfirst($attribute);
        if( method_exists($model, $methodName) )
        {
          call_user_func([$model, $methodName], $value);
        }
        else
        {
          $model->{$attribute} = $value;
        }
      }
      catch(Exception $e)
      {

      }
    }

    return $model;
  }
}