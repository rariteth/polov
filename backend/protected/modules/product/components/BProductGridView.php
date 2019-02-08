<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BProductGridView extends BCustomColumnsGridView
{
  protected function getGridColumns()
  {
    $columns = parent::getGridColumns();

    $filterData = $this->getParameterFilterData();
    $this->sortParameterFilterData($filterData);
    $this->setParameterFilterDataForColumns($columns, $filterData);
    $this->setParameterPrefix($columns);

    return $columns;
  }

  protected function getParameterFilterData()
  {
    $parameterIdList = CHtml::listData(BGridSettings::model()->visible()->filter()->parameter()->findAll(), 'name', 'name');

    $criteria = new CDbCriteria();
    $criteria->select = 'id';
    $criteria->addInCondition('id', $parameterIdList);
    $criteria->addCondition("`type` != 'text'");
    $daoParameter = new DaoParameter();
    $notTextParameterIdList = CHtml::listData($daoParameter->getParametersNameByCriteria($criteria), 'id', 'id');

    $variants = $daoParameter->getVariantsByAttributes(['param_id' => $notTextParameterIdList]);

    $filterData = [];
    foreach($variants as $variant)
    {
      $filterData[$variant['param_id']][$variant['id']] = $variant['name'];
    }

    return $filterData;
  }

  protected function sortParameterFilterData(&$filterData)
  {
    foreach($filterData as $paramNameId => $data)
    {
      asort($data);
      $filterData[$paramNameId] = $data;
    }
  }

  protected function setParameterFilterDataForColumns(&$columns, $filterData)
  {
    foreach($columns as $key => $column)
    {
      if( $this->isParameterColumn($column) )
      {
        if( $columns[$key]['filter'] !== false && !empty($filterData[$column['name']]) )
        {
          $columns[$key]['filter'] = $filterData[$column['name']];
          $columns[$key]['name'] = BProduct::PARAM_ID_PREFIX.$columns[$key]['name'];
        }
      }
    }
  }

  protected function isParameterColumn($column)
  {
    return is_numeric($column['name']);
  }

  /**
   * Устанавливаем префикс для обхода бага в JS
   * @param $columns
   */
  protected function setParameterPrefix(&$columns)
  {
    foreach($columns as $key => $column)
    {
      if( $this->isParameterColumn($column) )
      {
        $columns[$key]['name'] = BProduct::PARAM_ID_PREFIX.$columns[$key]['name'];
      }
    }
  }
}