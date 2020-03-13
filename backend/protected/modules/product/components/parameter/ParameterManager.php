<?php
Yii::import('backend.modules.product.ProductModuleConfig');
Yii::import('backend.modules.product.components.parameter.ParameterFilter');

class ParameterManager
{
  private $structure;

  /** @var ParameterFilter */
  private $filter;

  public function __construct($structure = null)
  {
    $this->structure = !is_null($structure) ? $structure : ProductModuleConfig::getInstance()->getParameterFilterChain();
    $this->filter = new ParameterFilter($this->structure);
  }

  /**
   * @return ParameterFilter
   */
  public function getFilter()
  {
    return $this->filter;
  }

  /**
   * @param CDbCriteria|null $criteria
   *
   * @return CArrayDataProvider
   */
  public function getGridDataProvider($criteria = null)
  {
    $groupCriteria = $this->getFilter()->getGridGroupListCriteria();

    return $this->createDataProvider($groupCriteria, $criteria);
  }

  /**
   * @param $productId
   *
   * @return CArrayDataProvider
   */
  public function getProductDataProvider($productId)
  {
    $conditionAttribute = ['product_id' => $productId];
    $assignmentList = $this->getAssignmentList($conditionAttribute);
    $parameterGroupCriteria = $this->getFilter()->getProductGroupListCriteria($assignmentList);
    $dataProvider = $this->createDataProvider($parameterGroupCriteria);

    $this->setProductParameterData($dataProvider, $conditionAttribute);

    return $dataProvider;
  }

  public function getOfferDataProvider($productId, $offerId)
  {
    $conditionAttribute = ['product_id' => $productId];
    $assignmentList = $this->getAssignmentList($conditionAttribute);
    $parameterGroupCriteria = $this->getFilter()->getProductGroupListCriteria($assignmentList);
    $parameterCriteria = new CDbCriteria();
    $parameterCriteria->addCondition('t.use_in_offer = 1');

    $dataProvider = $this->createDataProvider($parameterGroupCriteria, $parameterCriteria);
    $this->setOfferParameterData($dataProvider, ['offer_id' => $offerId]);

    return $dataProvider;
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return BProductParamName[]
   * @throws Exception
   */
  public function getFilteredGroupList(CDbCriteria $criteria)
  {
    $groupList = BProductParamName::model()->findAll($criteria);

    $this->setStructureFields($groupList);

    return $groupList;
  }

  private function getAssignmentList($attributes)
  {
    //что делать если множественная привязка продуктов
    $daoAssignments = new DaoAssignment();
    $assignmentList = array_map(function ($assignment) {
      $data = Arr::extract($assignment, AssignmentHelper::arrayTypeToField($this->structure));
      return array_combine(AssignmentHelper::arrayFieldToType(array_keys($data)),  $data);
    }, $daoAssignments->getAssignmentsRawByAttributes($attributes));

    return $assignmentList;
  }

  /**
   * @param $groupList
   *
   * @throws Exception
   */
  private function setStructureFields($groupList)
  {
    $dao = new DaoAssignment();
    $structureList = $dao->getStructureList($this->structure);

    foreach($groupList as $group)
    {
      $structureLabels = [];
      foreach($this->structure as $element)
      {
        if( !($elementValue = Arr::get($group->assignment, $element.'_id')) )
          continue;

        $structureLabels[$element] = Arr::get(Arr::get($structureList, $element, []), $elementValue, [['name' => '']])['name'];
      }
      if( !empty($structureLabels) )
        $group->fieldStructure = $structureLabels;
    }
  }

  private function setProductParameterData(CDataProvider $dataProvider, $attributes)
  {
    $this->fillVariants($dataProvider);

    $daoParameter = new DaoParameter();
    $parametersGroupedByParameterName = [];
    $parameterDataList = $daoParameter->getParametersByAttributes($attributes);
    array_walk($parameterDataList, function ($parameterData) use (&$parametersGroupedByParameterName) {
      $parametersGroupedByParameterName[$parameterData['param_id']][] = $parameterData;
    });

    $this->setParameterValues($dataProvider, $parametersGroupedByParameterName);
  }

  private function setOfferParameterData(CDataProvider $dataProvider, $attributes)
  {
    $this->fillVariants($dataProvider);

    $daoOfferParameter = new DaoOfferParameter();
    $parametersGroupedByParameterName = [];
    $parameterDataList = $daoOfferParameter->getParametersByAttributes($attributes);
    array_walk($parameterDataList, function ($parameterData) use (&$parametersGroupedByParameterName) {
      $parametersGroupedByParameterName[$parameterData['param_id']][] = $parameterData;
    });

    $this->setParameterValues($dataProvider, $parametersGroupedByParameterName);

  }

  private function setParameterValues(CDataProvider $dataProvider, $parametersGroupedByParameterName)
  {

    /** @var BProductParamName $parameterName */
    foreach($dataProvider->getData() as $parameterName)
    {
      $parameterName->value = null;

      foreach(Arr::get($parametersGroupedByParameterName, $parameterName->id, []) as $parameterData)
      {
        if( is_null($parameterData['variant_id']) )
        {
          $parameterName->value = $parameterData['value'];
        }
        else
        {
          $parameterName->value[] = $parameterData['variant_id'];
        }
      }
    }
  }

  /**
   * @param CDataProvider $dataProvider
   */
  private function fillVariants($dataProvider)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('param_id', $dataProvider->getKeys());
    $criteria->order = 'name';
    $variantsGroupedByParameterName = [];
    foreach(BProductParamVariant::model()->findAll($criteria) as $variant)
    {
      $variantsGroupedByParameterName[$variant->param_id][$variant->id] = $variant;
    }

    /** @var BProductParamName $parameterName */
    foreach($dataProvider->getData() as $parameterName)
    {
      $parameterName->variants = Arr::get($variantsGroupedByParameterName, $parameterName->id, []);
    }
  }

  private function getParameterCriteria($paramName, $product)
  {
    $filterByAttribute = $paramName->filterByAttribute;
    $attributeValue = $product->{$paramName->filterByAttribute};

    $criteria = new CDbCriteria();
    $criteria->order = 't.position';
    $criteria->with = array('assignment', 'variants');
    $criteria->addInCondition('assignment.'.$filterByAttribute, is_array($attributeValue) ? $attributeValue : array($attributeValue));
    $criteria->addCondition('(assignment.'.$filterByAttribute.' IS NULL OR assignment.'.$filterByAttribute.' = 0)', 'OR');

    $criteria->compare('t.id', '<>'.BProductParamName::ROOT_ID);
    $criteria->compare('parent', BProductParamName::ROOT_ID);

    return $criteria;
  }

  /**
   * @param CDbCriteria $parameterGroupCriteria
   * @param CDbCriteria $parameterCriteria
   *
   * @return BProductParamName[]
   * @throws Exception
   */
  private function getParameterList(CDbCriteria $parameterGroupCriteria, CDbCriteria $parameterCriteria = null)
  {
    $parametersList = [];
    $groups = $this->getFilteredGroupList($parameterGroupCriteria);

    if( is_null($parameterCriteria) )
      $parameterCriteria =  new CDbCriteria();
    $parameterCriteria->order = 't.position';
    if( $groups )
      $parameterCriteria->addInCondition('t.parent', CHtml::listData($groups, 'id', 'id'));

    $parametersByGroup = Arr::indexBy(BProductParamName::model()->findAll($parameterCriteria), 'parent', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    foreach($groups as $group)
    {
      /** @var BProductParamName[] $parameters */
      if( !($parameters = Arr::get($parametersByGroup, $group->id)) )
        continue;

      $parametersList[] = $group;

      foreach($parameters as $parameter)
      {
        $parameter->fieldStructure = $group->fieldStructure;
        $parametersList[] = $parameter;
      }
    }

    $this->setAliases($parametersList);

    return $parametersList;
  }

  /**
   * @param $parametersList
   *
   * @throws Exception
   */
  private function setAliases($parametersList)
  {
    if( (new BProductParamName())->asa('facetAliasBehavior') )
    {
      $allParameterIdList = array_map(function ($parameter) {
        return $parameter->id;
      }, $parametersList);

      $daoFacet = new DaoFacet();
      $parametersAliasData = Arr::indexBy($daoFacet->getParametersByAttributes(['parameter' => $allParameterIdList, 'field_type' => 'parameter']), 'parameter');

      array_walk($parametersList, function ($parameter) use ($parametersAliasData) {
        /** @var BProductParamName|FacetAliasBehavior $parameter */
        if( isset($parametersAliasData[$parameter->id]) )
          $parameter->setParamAliasCache($parametersAliasData[$parameter->id]['alias']);
        else
          $parameter->setParamAliasCache('');
      });
    }
  }

  private function createDataProvider(CDbCriteria $parameterGroupCriteria, CDbCriteria $parameterCriteria = null)
  {
    $parametersList = $this->getParameterList($parameterGroupCriteria, $parameterCriteria);

    return new CArrayDataProvider($parametersList, array(
      'pagination' => false
    ));
  }
}