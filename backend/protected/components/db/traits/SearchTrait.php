<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
trait SearchTrait
{
  /**
   * @param CDbCriteria $criteria
   *
   * @return BActiveDataProvider
   */
  public function search(CDbCriteria $criteria = null)
  {
    $searchCriteria = $this->getFinalSearchCriteria($criteria);
    $params = $this->getSearchParams();

    return new BActiveDataProvider($this, CMap::mergeArray(array('criteria' => $searchCriteria), $params));
  }

  final public function getFinalSearchCriteria(CDbCriteria $criteria = null)
  {
    if( !isset($criteria) )
      $criteria = new CDbCriteria();

    $this->onBeforeSearch(new CEvent($this, array('criteria' => $criteria)));

    $criteria = $this->getSearchCriteria($criteria);

    return $criteria;
  }

  /**
   * @param $event
   */
  public function onBeforeSearch($event)
  {
    $this->raiseEvent('onBeforeSearch', $event);
  }


  /**
   * Фильтр по умолчанию, при необходимости переопределить
   *
   * @param CDbCriteria $criteria
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    foreach($this->attributes as $attribute => $value)
    {
      /**
       * @var CMysqlColumnSchema $column
       */
      $column = Arr::get($this->getMetaData()->columns, $attribute);
      if( strpos($column->dbType, 'varchar') !== false || strpos($column->dbType, 'text') !== false )
        $criteria->compare('t.'.$attribute, trim($value), true);
      else
        $criteria->compare('t.'.$attribute, trim($value));
    }

    return $criteria;
  }

  /**
   * @return array of search params
   */
  protected function getSearchParams()
  {
    return array();
  }

}