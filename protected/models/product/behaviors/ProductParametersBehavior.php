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
      $this->parameters = $this->getParametersWithoutCaching($groupCriteria, $criteria);
    }

    return isset($key) ? Arr::filter($this->parameters, array('groupKey', 'key'), $key) : $this->parameters;
  }

  /**
   * @param CDbCriteria $groupCriteria критерия группы параметров
   * @param CDbCriteria|null|false $criteria критерия параметров
   *
   * @return ProductParameterName[]
   */
  public function getParametersWithoutCaching(CDbCriteria $groupCriteria = null, $criteria = null)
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

    $parameters = $productParamNames->search($criteria);
    $groupIdList = [];
    foreach($parameters as $parameter)
    {
      $groupIdList[$parameter->parent] = $parameter->parent;
      $parameter->setProductId($this->owner->id);
    }

    $groupCriteria = new CDbCriteria();
    $groupCriteria->index = 'id';
    $groupCriteria->addInCondition('id', $groupIdList);
    $groupList = ProductParameterName::model()->findAll($groupCriteria);

    array_walk($parameters, function (ProductParameterName $item) use ($groupList) {
      if( $group = Arr::get($groupList, $item->parent) )
      {
        $item->group = $group;
      }
    });

    ProductParameter::model()->setParameterValues($parameters);

    return $parameters;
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
   * @return ProductParameterName|null
   * @throws CHttpException
   */
  public function getParameterByKey($key, $notEmptyOnly = true)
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
    /** @var ProductParameterName[] $productParameters */
    $productParameters = $this->getParametersByAttributes(array('product' => 1), false, true, []);

    return $productParameters;
  }

  public function getParametersCardWithFilterLinks()
  {
    $parameters = $this->getParametersCard();

    if(Yii::app()->controller->route == 'product/one')
    {
      $filter = Yii::app()->filter->createCommon();
      $elements = $filter->elements()->getAll();

      $structure = $this->owner->section;
      if( !$structure )
        $structure = $this->owner->partition;

      $baseUrl = $structure->getUrl();

      /** @var ProductParameterName $parameterName */
      foreach($parameters as $parameterName)
      {
        if(!isset($elements[$parameterName->id]))
          continue;

        if(!($variants = $parameterName->values))
          continue;

        $urlParams = [];
        foreach($variants as $variant)
        {
          $url = Yii::app()->request->getFilterUrl([$parameterName->id => $variant->id], $baseUrl);
          $urlParams[] = CHtml::link($variant->name, $url);
        }

        if( !empty($urlParams))
          $parameterName->setPropertyValue('valueWithUrl', implode(', ',  $urlParams));
      }
    }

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
   * @param int $limit
   *
   * @return ProductParameterName[]
   * @throws CHttpException
   */
  public function getMainParameters($limit = 5)
  {
    $parameters = [];

    if( !empty($this->owner->getArticul()) )
      $parameters[] = $this->createFakeParameter('Артикул', $this->owner->getArticul());

    $parameters = array_merge($parameters, $this->getParametersLine());

    return array_slice($parameters, 0, $limit);
  }

  public function getTwoColumnCardParameters()
  {
    $parameters = [];

    if( !empty($this->owner->getArticul()) )
      $parameters[] = $this->createFakeParameter('Артикул', $this->owner->getArticul());

    $parameters = array_merge($parameters, $this->getParametersLine());

    return array_chunk($parameters, 2);
  }

  /**
   * @return \argilla\core\group\GroupList
   */
  public function getAllGroupedParameters()
  {
    $daoParameter = new DaoParameter();
    $criteria = new CDbCriteria();
    $criteria->select = 'param_id';
    $criteria->distinct;
    $criteria->compare('product_id', $this->owner->id);
    $parameterIdList = CHtml::listData($daoParameter->getParametersByCriteria($criteria, false, null), 'param_id', 'param_id');

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $parameterIdList);
    $allParameters = $this->getParametersWithoutCaching(null, $criteria);

    $groupList = new \argilla\core\group\GroupList();

    foreach($allParameters as $parameter)
    {
      $groupId = $parameter->group->id;

      if( !($group = $groupList->getGroup($groupId)) )
      {
        $group = new \argilla\core\group\Group($parameter->group->name, $groupId);
        $groupList->addGroup($group);
      }

      $group->addItem($parameter);
    }

    return $groupList;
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
   * @param null $id
   *
   * @return ProductParameter|stdClass
   */
  private function createFakeParameter($name, $value, $key = 'fake', $id = null)
  {
    $parameter = new stdClass();
    $parameter->name = $name;
    $parameter->value = $value;
    $parameter->key = $key;
    $parameter->id = $id;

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
   * @return ProductParameterName[]|ProductParameterName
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
