<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
trait RelatedModelsTrait
{
  /**
   * @param bool $runValidation
   * @param null $attributes
   *
   * @return bool
   */
  public function save($runValidation = true, $attributes = null)
  {
    if( $this->isNestedSetModel() )
    {
      if( $this->isNewRecord )
      {
        $modelName = get_class($this);
        $parent = $modelName::model()->findByPk($this->parent);
        $result = $this->appendTo($parent);
      }
      else
        $result = $this->saveNode($runValidation, $attributes);

      return $result;
    }

    return parent::save($runValidation, $attributes);
  }

  /**
   * Сохраняем данные в моделях, связанных через отношение
   *
   * @param $relationName
   * @param array $relatedData
   * @param bool $ignoreEmptyItems
   *
   * @return bool
   * @throws CHttpException
   */
  public function saveRelatedModels($relationName, array $relatedData, $ignoreEmptyItems = true)
  {
    $models = $this->prepareModels($relationName, $relatedData, $ignoreEmptyItems);

    if( !$this->validateRelatedModels($models) )
      return false;

    foreach($models as $id => $model)
    {
      if( !$model->save(false) )
        throw new CHttpException(500, "Не удается сохранить зависимую модель ".get_class($model));
    }

    return true;
  }

  /**
   * @param BActiveRecord[] $models
   *
   * @return bool
   */
  public function validateRelatedModels(array $models)
  {
    $validationError = false;

    foreach($models as $id => $model)
    {
      if( !$model->validate() )
      {
        foreach($model->errors as $errors)
          foreach($errors as $value)
            $this->addError('relatedModelErrors', $value);

        $validationError = true;
      }
    }

    return !$validationError;
  }

  /**
   * @param $relationName
   * @param array $relatedData
   * @param bool|true $ignoreEmptyItems
   *
   * @return BActiveRecord[]
   */
  public function prepareModels($relationName, array $relatedData, $ignoreEmptyItems = true)
  {
    $models = array();
    $relation = $this->getActiveRelation($relationName);
    $className = $relation ? $relation->className : null;

    if( is_null($className) )
      return $models;

    if( is_array(reset($relatedData)) )
    {
      foreach($relatedData as $id => $attributes)
      {
        $value = trim(implode("", $attributes));

        if( empty($value) && $ignoreEmptyItems )
          continue;

        $models[$id] = $this->prepareModel($className, $relation, $id, $attributes);
      }
    }
    else
    {
      if( $relatedModel = $this->{$relationName} )
      {
        $models[$relatedModel->primaryKey] = $this->prepareModel($className, $relation, $relatedModel->primaryKey, $relatedData);
      }
      else
      {
        $models[] = $this->prepareModel($className, $relation, null, $relatedData);
      }
    }

    return $models;
  }

  /**
   * @param string $className
   * @param CActiveRelation $relation
   * @param integer $id
   * @param array $attributes
   *
   * @return BActiveRecord
   */
  private function prepareModel($className, $relation, $id, $attributes)
  {
    /**
     * @var BActiveRecord $model
     */
    $model = $className::model()->findByPk($id);

    if( !$model )
    {
      $model = new $className();
      $model->{$relation->foreignKey} = $this->getPrimaryKey();
    }

    $model->setAttributes(Arr::trim($attributes));

    return $model;
  }

  /**
   * Проверка на поддержку моделью nested set
   * @return bool
   */
  private function isNestedSetModel()
  {
    return $this->asa('nestedSetBehavior') !== null;
  }
}