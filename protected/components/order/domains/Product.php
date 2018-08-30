<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\domains;

use argilla\order\entity\ProductItemCollection;

class Product extends \argilla\order\entity\Product implements \JsonSerializable
{
  public function __construct()
  {
    $this->setId(null);
    $this->setOrderId(null);
    $this->setOwnerId(null);
    $this->setType('Product');
    $this->setSum(0);
    $this->setName('');
    $this->setPrice(0);
    $this->setCount(1);
    $this->setUrl('');
    $this->setImage('');
    $this->setArticul('');
    $this->setGuid(null);
    $this->itemCollection = new ProductItemCollection();
  }

  public function calcSum()
  {
    $sum = $this->getPrice() * $this->getCount();
    $this->setSum($sum);
  }

  public function jsonSerialize()
  {
    return [
      'id' => $this->getOwnerId(),
      'name' => $this->getName(),
      'price' => $this->getPrice(),
      'quantity' => $this->getCount()
    ];
  }
}