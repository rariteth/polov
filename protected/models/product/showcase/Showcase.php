<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package
 */
class Showcase extends CComponent implements IteratorAggregate, Countable, ArrayAccess
{
  /**
   * @var CDbCriteria
   */
  private $criteria;

  /**
   * @var ShowcaseTab[]
   */
  private $tabs = array();

  public function __construct(CDbCriteria $defaultCriteria, $checkDump = true)
  {
    $this->criteria = $defaultCriteria;
    $this->criteria->compare('t.visible', 1);

    if( $checkDump )
      $this->criteria->compare('dump', '<>'.ProductDump::NOT_AVAILABLE);
  }

  /**
   * @param $name
   * @param $column
   * @param $value
   * @param $parameters
   */
  public function createTabByCondition($name, $column, $value, $parameters = [])
  {
    $criteria = new CDbCriteria();
    $criteria->compare($column, $value);

    $this->createTabByCriteria($name, $criteria, $parameters);
  }

  public function createTabByInCondition($name, $column, $values, $parameters)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition($column, $values);
    $criteria->order = "FIND_IN_SET(t.id, '".implode(',', $values)."')";

    $this->createTabByCriteria($name, $criteria, $parameters);
  }

  /**
   * @param $name
   * @param CDbCriteria $criteria
   * @param array $parameters
   * @param bool $randomSort
   *
   * @throws CException
   */
  public function createTabByCriteria($name, CDbCriteria $criteria, $parameters = [], $randomSort = true)
  {
    $criteria->mergeWith($this->criteria);
    $productList = ProductListFactory::getInstance()->createProductListLite($criteria, null, null, true, false);

    if( $randomSort )
      $dataProvider = $productList->getRandomDataProvider();
    else
      $dataProvider = $productList->getDataProvider();

    if( $dataProvider && $dataProvider->totalItemCount )
    {
      $this->tabs[$name] = new ShowcaseTab($name, $dataProvider, $this->count(), $parameters);
    }
  }

  /**
   * @return ArrayIterator|Traversable
   */
  public function getIterator()
  {
    return new ArrayIterator($this->tabs);
  }

  /**
   * @return int
   */
  public function count()
  {
    return count($this->tabs);
  }

  /**
   * @param mixed $offset
   *
   * @return bool
   */
  public function offsetExists($offset)
  {
    return isset($this->tabs[$offset]);
  }

  /**
   * @param mixed $offset
   *
   * @return mixed|null
   */
  public function offsetGet($offset)
  {
    return $this->offsetExists($offset) ? $this->tabs[$offset] : null;
  }

  /**
   * @param mixed $offset
   * @param mixed $value
   */
  public function offsetSet($offset, $value)
  {
    if( is_null($offset) )
      $this->tabs[] = $value;
    else
      $this->tabs[$offset] = $value;
  }

  /**
   * @param mixed $offset
   */
  public function offsetUnset($offset)
  {
    unset($this->tabs[$offset]);
  }

  public function isNotEmpty()
  {
    foreach($this->tabs as $tab)
    {
      if( $tab->getDataProvider()->totalItemCount > 0)
        return true;
    }

    return false;
  }
}