<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractCollectionCustomParameter extends CComponent
{
  protected $primaryKey;

  protected $itemType;

  protected $itemValue;

  protected $itemName;

  protected $itemAmount;

  protected $itemPrice;

  public function __construct($name, $value, $type, $pk = null)
  {
    $this->itemName = $name;
    $this->itemValue = $value;
    $this->itemType = $type;
    $this->primaryKey = $pk;

    $this->attachBehavior('collectionElement', array('class' => 'FCollectionElementBehavior'));
  }

  public function getOrderItemType()
  {
    return $this->itemType;
  }

  public function getPrimaryKey()
  {
    return $this->primaryKey;
  }

  public function getOrderItemName()
  {
    return $this->itemName;
  }

  public function getOrderItemValue()
  {
    return $this->itemValue;
  }

  public function getOrderItemAmount()
  {
    return $this->itemAmount;
  }

  public function getOrderItemPrice()
  {
    return $this->itemPrice;
  }

  public function setOrderItemAmount($itemAmount)
  {
    $this->itemAmount = $itemAmount;
  }

  public function setOrderItemPrice($itemPrice)
  {
    $this->itemPrice = $itemPrice;
  }

  public abstract function isHidden();
}