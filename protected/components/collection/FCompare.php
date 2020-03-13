<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
namespace argilla\collection;

use argilla\collection\components\CollectionManager;
use argilla\collection\ui\CompareUI;
use \CDbCriteria, \CHtml;
use \ProductList, \Product;

/**
 * Class FCompare
 * @package argilla\collection
 * @property CompareUI $ui
 */
class FCompare extends CollectionManager
{
  /**
   * @var CompareUI
   */
  public $ui;

  /**
   * @var string $groupRelation - Релейшн по которому будут группироваться товары
   */
  public $groupRelation = 'partition';

  protected $groups;

  protected $elements;

  public function getGroups($refresh = false)
  {
    if( is_null($this->groups) || $refresh )
    {
      $this->groups = array();

      foreach($this->collection->getIterator() as $element)
      {
        $group = $this->getElementGroup($element);
        $this->groups[$group->id] = $group;
      }
    }

    return $this->groups;
  }

  public function getElementsByGroup($id, $refresh = false)
  {
    if( is_null($this->elements) || !isset($this->elements[$id]) || $refresh )
    {
      $this->elements[$id] = array();

      foreach($this->collection->getIterator() as $element)
        if( $this->getElementGroup($element)->id == $id )
          $this->elements[$id][] = $element;
    }

    return $this->elements[$id];
  }

  public function getProductListByGroup($id)
  {
    $productsCriteria = new CDbCriteria();
    $productsCriteria->addInCondition('t.id', CHtml::listData($this->getElementsByGroup($id), 'id', 'id'));
    $productsCriteria->index = 'id';

    $productList = new ProductList($productsCriteria, null, false);
    $productList->parametersCriteria = $this->getProductsCompareCriteria($id);

    /**
     * @var Product $product
     */
    foreach($productList->getDataProvider()->getData() as $product)
    {
      foreach($this->collection->getIterator() as $collectionProduct)
      {
        if( $product->id == $collectionProduct->id )
          $product->setCollectionElement($collectionProduct->getCollectionElement());
      }
    }

    return $productList;
  }

  public function countAmount()
  {
    return $this->count();
  }

  public function countAmountByGroup($id, $refresh = false)
  {
    return count($this->getElementsByGroup($id, $refresh));
  }

  protected function getElementGroup($element)
  {
    return $element->{$this->groupRelation};
  }

  protected function getProductsCompareCriteria($groupId)
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('assignment.section_id IS NULL', 'OR');
    $criteria->addCondition('assignment.section_id = 0', 'OR');
    $criteria->compare('assignment.section_id', $groupId, false, 'OR');
    $criteria->compare('t.product', 1, false);
    $criteria->with = array('assignment');

    return $criteria;
  }

  protected function createUI()
  {
    $compareUI = new CompareUI($this->keyCollection, $this->collection);
    $compareUI->groupRelation = $this->groupRelation;

    return $compareUI;
  }
}