<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParameterUpdater extends ParameterWriter
{
  protected $legacyParameters = array();

  /**
   * @param $parentId
   * @param ParamContainer[] $parametersData
   */
  public function updateParameters($parentId, $parametersData)
  {
    $preparedParameters = $this->prepareParameters($parentId, $parametersData);
    $this->update($parentId, $preparedParameters);
  }

  public function loadLegacyParameters($idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition($this->parentIdField, $idList);

    $parametersGropedByParent = Arr::indexBy($this->dao->getParametersByCriteria($criteria, true), $this->parentIdField, Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $this->legacyParameters = array();

    foreach($parametersGropedByParent as $parentId => $group)
    {
      $this->legacyParameters[$parentId] = Arr::indexBy($group, 'param_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    }
  }

  /**
   * @param $parentId
   * @param ParamContainer[] $parametersData
   *
   * @return array
   */
  protected function prepareParameters($parentId, $parametersData)
  {
    $preparedParameters = [];

    foreach($parametersData as $paramContainer)
    {
      try
      {
        //$this->checkParameter($paramContainer);
        $this->addParameterNameGroup($paramContainer);
        $this->addParameterName($paramContainer);
        $this->addParameterVariant($paramContainer);

        $preparedParameters[$paramContainer->getParamNameId()][] = $paramContainer;
      }
      catch(CDbException $e)
      {
        $this->logger->warning($this->crateErrorMessage($e, $parentId, $paramContainer));
      }
    }

    return $preparedParameters;
  }
  /**
   * @param $parentId
   * @param  array $parametersData
   */
  protected function update($parentId, array $parametersData)
  {
    /**
     * @var ParamContainer[] $params
     */
    foreach($parametersData as $paramNameId => $params)
    {
      if( isset($this->legacyParameters[$parentId][$paramNameId]) )
      {
        // если прораетры не изменились, то пропускаем итерацию
        if( $this->sameParamsData($this->legacyParameters[$parentId][$paramNameId], $params) )
          continue;

        $this->deleteParameters($parentId, $paramNameId);
      }

      foreach($params as $paramContainer)
      {
        $this->addParameter($parentId, $paramContainer);
      }
    }
  }

  protected function deleteParameters($parentId, $paramNameId)
  {
    $this->dao->deleteParameters([$this->parentIdField => $parentId, 'param_id' => $paramNameId]);
  }

  private function sameParamsData($legacy, $new)
  {
    $legacyIndex = $this->createCompareIndex($legacy);
    $newIndex = $this->createCompareIndex(array_map(function(ParamContainer $element){
      return [
        'variant_id' => $element->getVariantId(),
        'value' => empty($element->getVariantId()) ? $element->getValue() : null
      ];
    }, $new));

    return $legacyIndex == $newIndex;
  }

  private function createCompareIndex($params)
  {
    $indexList = [];
    foreach($params as $param)
    {
      $index = $param['variant_id'].'_'.$param['value'];
      $indexList[$index] = $index;
    }
    asort($indexList);

    return $indexList;
  }
}