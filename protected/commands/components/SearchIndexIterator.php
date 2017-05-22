<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.AbstractSqlIterator');

class SearchIndexIterator extends AbstractSqlIterator
{
  public $primaryKey = 'product_id';

  protected $parameterIdList;

  protected $parameters;

  protected $variants;

  /**
   * @var DaoParameter
   */
  private $daoParameter;

  public function current()
  {
    $data = parent::current();

    $data['parameters'] = [];
    foreach(Arr::get($this->parameters, $data['product_id'], []) as $parameter)
    {
      $data['parameters'][] = $this->variants[$parameter['param_id']][$parameter['variant_id']]['name'];
    }

    return $data;
  }

  public function afterFetchData()
  {
    $this->parameters = Arr::indexBy($this->daoParameter->getParametersByAttributes(['param_id' => $this->parameterIdList, 'product_id' => $this->getKeys()]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function clearCache()
  {
    $this->parameters = [];
  }

  protected function init()
  {
    $this->daoParameter = new DaoParameter();
    $this->parameterIdList = $this->getParameterIdList();
    $this->variants = $this->getVariantsData($this->parameterIdList);
  }

  protected function getParameterIdList()
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.key', [WineHelper::SUGAR_PARAMETER_KEY, WineHelper::GRAPES_PARAMETER_KEY]);

    return array_keys($this->daoParameter->getParametersNameByCriteria($criteria, false, 'id'));
  }

  protected function getVariantsData($parameterIdList)
  {
    $variantsData = [];
    foreach($parameterIdList as $parameterId)
    {
      $variantsData[$parameterId] = $this->daoParameter->getVariantsByAttributes(['param_id' => $parameterId], false, 'id');
    }

    return $variantsData;
  }
}