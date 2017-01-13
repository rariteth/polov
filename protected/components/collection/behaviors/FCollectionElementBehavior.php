<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
use argilla\collection\base\FCollectionElement;
use argilla\collection\components\FCollection;

/**
 * Class FCollectionElementBehavior
 *
 * @property FActiveRecord $owner
 * @property integer $sum
 * @property integer $collectionAmount
 * @property integer $collectionIndex
 * @property integer $collectionItems
 */
class FCollectionElementBehavior extends CBehavior
{
  /**
   * @var FCollectionElement
   */
  protected $collectionElement;

  /**
   * @param string|null $index
   *
   * @return FCollection|null
   */
  public function getCollectionItems($index = null)
  {
    if( is_null($this->collectionElement) )
      return null;

    if( is_null($index) )
      return $this->collectionElement->items;
    else
    {
      return !is_null($this->collectionElement->items) && isset($this->collectionElement->items[$index]) ? $this->collectionElement->items[$index] : null;
    }
  }

  /**
   * @param $index
   * @param $key
   * @param $value
   *
   * @return array
   */
  public function collectionItemsListData($index, $key, $value)
  {
    if( $items = $this->getCollectionItems($index) )
      return CHtml::listData($items, $key, $value);

    return array();
  }

  /**
   * Метод вызывается после создания обекта колекции
   */
  public function afterCreateCollection()
  {
  }

  /**
   * @return array
   */
  public function defaultCollectionItems()
  {
    return array();
  }

  /**
   * Внутренние параметры заказа, не проходящие через коллекцию (те которые нальзя изменять)
   *
   * @return array|FCollectionCustomParameter[]
   */
  public function innerCollectionItems()
  {
    return array();
  }

  public function toArray()
  {
    return array(
      'id' => $this->owner->primaryKey,
      'type' => Utils::toSnakeCase(get_class($this->owner))
    );
  }

  public function getOrderItemType()
  {
    return get_class($this->owner);
  }

  public function getPrimaryKey()
  {
    return $this->owner->getPrimaryKey();
  }

  public function getOrderItemName()
  {
    return 'Не задано';
  }

  public function getOrderItemValue()
  {
    return (string)$this->owner;
  }

  public function getOrderItemAmount()
  {
    return 0;
  }

  public function getOrderItemPrice()
  {
    return 0;
  }

  public function getGetExternalId()
  {
    return '';
  }

  protected function getCollectionIndex()
  {
    return isset($this->collectionElement) ? $this->collectionElement->index : null;
  }

  protected function getCollectionAmount()
  {
    return isset($this->collectionElement) ? $this->collectionElement->amount : 1;
  }

  public function setCollectionAmount($amount)
  {
    if(isset($this->collectionElement))
      $this->collectionElement->amount = $amount;
  }

  protected function setCollectionElement($link)
  {
    $this->collectionElement = $link;
  }

  protected function getCollectionElement()
  {
    return $this->collectionElement;
  }
}