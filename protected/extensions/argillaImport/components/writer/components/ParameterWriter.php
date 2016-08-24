<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParameterWriter extends AbstractLogClass
{
  /**
   * @var DaoParametersBehavior
   */
  protected $dao;

  protected $parentIdField = 'product_id';

  /**
   * @var AssignmentContainer[]
   */
  protected $assignment;

  protected $legacyParameters = array();

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);

    $this->init();
  }

  /**
   * @param string $parentId
   * @param ParamContainer[] $parametersData
   */
  public function addParameters($parentId, $parametersData)
  {
    foreach($parametersData as $paramContainer)
    {
      try
      {
        $this->checkParameter($paramContainer);
        $this->addParameterNameGroup($paramContainer);
        $this->addParameterName($paramContainer);
        $this->addParameterVariant($paramContainer);
        $this->addParameter($parentId, $paramContainer);
      }
      catch(CDbException $e)
      {
        $this->logger->warning($this->crateErrorMessage($e, $parentId, $paramContainer));
      }
    }
  }

  public function setAssignments($assignments)
  {
    if( !($assignment = Arr::reset($assignments)) )
      return;


    $this->assignment = $assignment;

    /**
     * @var AssignmentContainer $assignmentContainer
     */
    /*    if( !($assignmentContainer = Arr::get($assignment, $groupByAssignment)) )
          return;

        $id = $assignmentContainer->getId();*/
  }

  public function updateParameters($parentId, $parametersData)
  {
    foreach($parametersData as $paramContainer)
    {
      try
      {
        $this->checkParameter($paramContainer);
        $this->addParameterNameGroup($paramContainer);
        $this->addParameterName($paramContainer);

        // Пропускаем сеществующие параметры
        if( isset($this->legacyParameters[$parentId][$paramContainer->getParamNameId()]) )
          continue;

        $this->addParameterVariant($paramContainer);
        $this->addParameter($parentId, $paramContainer);
      }
      catch(CDbException $e)
      {
        $this->logger->warning($this->crateErrorMessage($e, $parentId, $paramContainer));
      }
    }
  }

  public function loadLegacyParameters($productsIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition($this->parentIdField, $productsIdList);

    $parametersGropedByParent = Arr::indexBy($this->dao->getParametersByCriteria($criteria, true), $this->parentIdField, Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $this->legacyParameters = array();

    foreach($parametersGropedByParent as $parentId => $group)
    {
      $this->legacyParameters[$parentId] = Arr::indexBy($group, 'param_id');
    }
  }

  protected function addParameterNameGroup(ParamContainer $paramContainer)
  {
    $paramGroup = $paramContainer->getParamGroup();
    $paramGroup->setAssignment($this->assignment);

    if( $paramGroup->getId() )
      return;

    $paramGroupName = $paramGroup->getName();

    if( ($data = $this->dao->getParameterGroupByAttributes(array('name' => $paramGroupName))) )
    {
      $paramGroup->setId($data['id']);
    }
    else
    {
      $id = $this->dao->insertParameterGroup(array('name' => $paramGroupName));
      $paramGroup->setId($id);

      $tree = $paramGroup->getAssignmentTreeAttributes();
      $tree['param_id'] = $id;
      $this->dao->insertParameterAssignment($tree);
    }
  }

  /**
   * @param ParamContainer $paramContainer
   */
  protected function addParameterName(ParamContainer $paramContainer)
  {
    if( $paramContainer->getParamNameId() )
      return;

    if( $parameterName = $this->getParameterName($paramContainer) )
    {
      $paramContainer->setParamNameId($parameterName['id']);
    }
    else
    {
      $parameterName = $this->saveParameterName($paramContainer);
    }

    $paramContainer->setParamNameId($parameterName['id']);
  }

  /**
   * @param ParamContainer $paramContainer
   */
  protected function addParameterVariant(ParamContainer $paramContainer)
  {
    if( $paramContainer->getVariantId() || $paramContainer->getType() == ParamContainer::TEXT )
      return;

    if( $variant = $this->getParameterVariant($paramContainer) )
    {
      $paramContainer->setVariantId($variant['id']);
    }
    else
    {
      $data = array(
        'param_id' => $paramContainer->getParamNameId(),
        'name' => $paramContainer->getValue()
      );

      if( $paramContainer->getVariantSyncId() )
        $data['sync_id'] = $paramContainer->getVariantSyncId();

      $variantId = $this->dao->insertVariant($data);
      $paramContainer->setVariantId($variantId);
    }
  }

  protected function getParameterVariant(ParamContainer $paramContainer)
  {
    $attributes = array();

    if( !empty($paramContainer->getVariantSyncId()) )
      $attributes['sync_id'] = $paramContainer->getVariantSyncId();
    else
    {
      $attributes['name'] = $paramContainer->getValue();
      $attributes['param_id'] = $paramContainer->getParamNameId();
    }

    return $this->dao->getVariantByAttributes($attributes, true);
  }

  /**
   * @param $parentId
   * @param ParamContainer $paramContainer
   */
  protected function addParameter($parentId, ParamContainer $paramContainer)
  {
    $data = array(
      'param_id' => $paramContainer->getParamNameId(),
      $this->parentIdField => $parentId,
    );

    if( $paramContainer->getType() == ParamContainer::TEXT )
    {
      $data['variant_id'] = null;
      $data['value'] = $paramContainer->getValue();
    }
    else
    {
      $data['variant_id'] = $paramContainer->getVariantId();
      $data['value'] = null;
    }

    $this->dao->insertParameter($data);
  }

  protected function getParameterName(ParamContainer $paramContainer)
  {
    $attributes = array();

    if( $parentId = $paramContainer->getParamGroup()->getId() )
      $attributes['parent'] = $parentId;

    if( !empty($paramContainer->getParamNameSyncId()) )
    {
      $attributes['sync_id'] = $paramContainer->getParamNameSyncId();
    }
    else
    {
      $attributes['name'] = $paramContainer->getName();
    }

    return $this->dao->getParameterNameByAttributes($attributes);
  }

  protected function saveParameterName(ParamContainer $paramContainer)
  {
    $data = array(
      'name' => $paramContainer->getName(),
      'parent' => $paramContainer->getParamGroup()->getId(),
      'type' => $paramContainer->getType(),
      'visible' => 1,
    );

    if( $paramContainer->getParamNameSyncId() )
      $data['sync_id'] = $paramContainer->getParamNameSyncId();

    $id = $this->dao->insertParameterName($data);

    return $this->dao->getParameterNameByAttributes(array('id' => $id));
  }

  protected function init()
  {
    $this->dao = new DaoParametersBehavior();
    $this->dao->init();
  }

  /**
   * @param CDbException $e
   * @param $parentId
   * @param ParamContainer $paramContainer
   *
   * @return string
   */
  protected function crateErrorMessage(CDbException $e, $parentId, ParamContainer $paramContainer)
  {
    $message = "Ошибка при попытке записи параметрав ".$this->parentIdField." = ".$parentId.PHP_EOL;

    if( strpos($e->getMessage(), 'Duplicate entry') )
    {
      if( strpos($e->getMessage(), trim(DaoParametersBehavior::VARIANT_TABLE, '{}')) )
        $message .= "Дублирование ключа варианта".PHP_EOL;
      else if( strpos($e->getMessage(), trim(DaoParametersBehavior::PARAMETER_TABLE, '{}')) )
        $message .= "Дублирование ключа праметра ".PHP_EOL;
      else
        $message .= $e->getMessage().PHP_EOL;
    }
    else
    {
      $message .= $e->getMessage().PHP_EOL;
    }
    $message .= print_r($paramContainer, true);

    return $message;
  }

  protected function checkParameter(ParamContainer $paramContainer)
  {
    if( empty(($paramContainer->getValue())) )
      throw new RuntimeException('Пустой параметер'.PHP_EOL.print_r($paramContainer, true));
  }
}