<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.behaviors
 */

/**
 * Class ProductParametersBehavior
 * Поведение для работы с параметрами продукта
 *
 * @property Product $owner
 */
class ProductParametersBehavior extends CModelBehavior
{
  /**
   * @var ProductParameterName[]
   */
  protected $parameters;

  /**
   * @var array
   */
  private $cache;

  /**
   * @param null $key
   * @param CDbCriteria $groupCriteria критерия группы параметров
   * @param CDbCriteria|null|false $criteria критерия параметров
   *
   * @return ProductParameterName[]
   */
  public function getParameters($key = null, CDbCriteria $groupCriteria = null, $criteria = null)
  {
    if( !isset($this->parameters) )
    {
      $productParamNames = ProductParameterName::model();
      if( !is_null($groupCriteria) )
        $productParamNames->setGroupCriteria($groupCriteria);

      if( empty($this->owner->parent) && !empty($this->owner->section) )
        $productParamNames->addAssignmentCondition(array('section_id' => $this->owner->section->id));

      if( $criteria === null )
      {
        $criteria = new CDbCriteria();
        $criteria->compare('t.product', 1);
        $criteria->compare('t.system', 1, false, 'OR');
      }
      $criteria->addInCondition('t.id', $this->getCurrentProductParameterNameIds());

      $this->parameters = $productParamNames->search($criteria);

      foreach($this->parameters as $parameter)
        $parameter->setProductId($this->owner->id);

      ProductParameter::model()->setParameterValues($this->parameters);
    }

    return isset($key) ? Arr::filter($this->parameters, array('groupKey', 'key'), $key) : $this->parameters;
  }

  /**
   * @param array $parameters
   *
   * @return $this
   */
  public function setParameters($parameters = array())
  {
    $this->parameters = $parameters;
    return $this;
  }

  /**
   * @param $parameter
   */
  public function addParameter($parameter)
  {
    $this->parameters[] = $parameter;
  }

  /**
   * @param $id
   * @param bool $notEmptyOnly
   *
   * @return ProductParameterName
   * @throws CHttpException
   */
  public function getParameterById($id, $notEmptyOnly = true)
  {
    return $this->getParametersByAttributes(array('id' => $id), true, $notEmptyOnly);
  }

  /**
   * @param array $idList
   * @param bool|true $notEmptyOnly
   *
   * @return null|ProductParameterName[]
   * @throws CHttpException
   */
  public function getParametersByIdList(array $idList, $notEmptyOnly = true)
  {
    return $this->getParametersByAttributes(array('id' => $idList), false, $notEmptyOnly);
  }

  /**
   * @param string|array $key
   * @param bool $notEmptyOnly
   *
   * @return array
   * @throws CHttpException
   */
  public function getParameterByKey($key, $notEmptyOnly = true )
  {
    return $this->getParametersByAttributes(array('key' => $key), true, $notEmptyOnly);
  }

  /**
   * @param string|array $keys
   * @param bool $notEmptyOnly
   *
   * @return null|ProductParameterName[]
   * @throws CHttpException
   */
  public function getParametersByKeys(array $keys, $notEmptyOnly = true)
  {
    return $this->getParametersByAttributes(array('key' => $keys), false, $notEmptyOnly);
  }

  /**
   * @return ProductParameterName[]
   * @throws CHttpException
   */
  public function getParametersCard()
  {
    $productParameters = $this->getParametersByAttributes(array('product' => 1), false, true, []);

    $parameters = [];
    if( !empty($this->owner->articul) )
      $parameters[] = $this->createFakeParameter('Артикул', $this->owner->articul);

    if( !empty($this->owner->collection) )
      $parameters[] = $this->createFakeParameter('Коллекция', $this->owner->collection->name, 'url');

    if( !empty($this->owner->category) )
      $parameters[] = $this->createFakeParameter('Бренд', $this->owner->category->name, 'url');

    if( $length = $this->owner->size()->getLengthText() )
      $parameters[] = $this->createFakeParameter('Длинна', $length);

    if( $width = $this->owner->size()->getWidthText() )
      $parameters[] = $this->createFakeParameter('Ширина', $width);

    if( $rapport = $this->owner->size()->getRapportText() )
      $parameters[] = $this->createFakeParameter('Раппорт', $rapport);

    $parameters = array_merge($parameters, $productParameters);


    return $parameters;
  }

  /**
   * @return ProductParameterName[]
   * @throws CHttpException
   */
  public function getParametersLine()
  {
    return $this->getParametersByAttributes(array('section_list' => 1));
  }

  /**
   * @return ProductParameterName[]
   * @throws CHttpException
   */
  public function getParametersTablet()
  {
    $productParameters = $this->getParametersByAttributes(array('section' => 1));

    $parameters = [];

    if( !empty($this->owner->country) )
      $parameters[] = $this->createFakeParameter('Страна', $this->owner->country->name);

    $size = $this->owner->size()->getLengthWidthMeter();
    if ($size)
      $parameters[] = $this->createFakeParameter('Размеры', $size . ' м');

    $parameters = array_merge($productParameters, $parameters);

    return $parameters;
  }

  /**
   * @param ProductParameterName[] $parameters
   *
   * @return array
   */
  public function getSubgroupList(array $parameters)
  {
    $subgroup = array();
    foreach($parameters as $parameter)
    {
      if( !isset($subgroup[$parameter->subgroup]) )
      {
        $subgroup[$parameter->subgroup] = [
          'name' => $parameter->subgroup,
          'items' => [$parameter]
        ];
      }
      else
      {
        $subgroup[$parameter->subgroup]['items'][] = $parameter;
      }
    }

    return $subgroup;
  }

  private function getCurrentProductParameterNameIds()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('product_id', $this->owner->primaryKey);
    $criteria->select = 'param_id';

    $command = Yii::app()->db->commandBuilder->createFindCommand(ProductParameter::model()->tableName(), $criteria);

    return $command->queryColumn();
  }

  /**
   * @param string $name
   * @param string $value
   * @param string $key
   *
   * @return ProductParameter|stdClass
   */
  private function createFakeParameter($name, $value, $key = 'fake')
  {
    $parameter = new stdClass();
    $parameter->name = $name;
    $parameter->value = $value;
    $parameter->key = $key;
    $parameter->id = null;

    return $parameter;
  }

  /**
   * Выбирает параметры по заданным атрибутам
   * Пример:
   * $this->getParametersByAttributes(array('section_list' => 1));
   * $this->getParametersByAttributes(array('key' => array('test', 'test2')));
   * $this->getParametersByAttributes(array('id' => 'test'), true);
   *
   * @param array $attributes
   * @param bool $onlyOne только один параметр
   * @param bool|true $notEmptyValue
   * @param array $exceptionKeys
   *
   * @return array
   * @throws CHttpException
   */
  private function getParametersByAttributes(array $attributes, $onlyOne = false, $notEmptyValue = true, $exceptionKeys = array())
  {
    $cacheKey = serialize(func_get_args());

    if( !isset($this->cache[$cacheKey]) )
    {
      $parameters = array();

      foreach($this->getParameters() as $parameter)
      {
        if( $notEmptyValue && empty($parameter->value) )
          continue;

        if( !empty($exceptionKeys) && (in_array($parameter->key, $exceptionKeys) || in_array($parameter->getGroupKey(), $exceptionKeys)) )
          continue;

        if( !empty($attributes) )
        {
          $attributesSuccess = false;

          foreach($attributes as $attribute => $value)
          {
            if( property_exists($parameter, $attribute) )
              throw new CHttpException(500, "Свойство ".$attribute." не доступно в классе ".get_class($parameter));

            if( (is_array($value) && in_array($parameter->{$attribute}, $value)) || $parameter->{$attribute} == $value )
            {
              $attributesSuccess = true;
            }
            else
            {
              $attributesSuccess = false;
              break;
            }
          }

          if( $attributesSuccess )
            $parameters[] = $parameter;
        }
        else
          $parameters[] = $parameter;
      }

      $this->cache[$cacheKey] = $onlyOne ? Arr::reset($parameters) : $parameters;
    }

    return $this->cache[$cacheKey];
  }
}
