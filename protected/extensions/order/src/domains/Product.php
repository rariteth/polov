<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

class Product extends \argilla\ext\order\entity\Product
{
  public function __construct()
  {
    $this->setId(null);
    $this->setOrderId(null);
    $this->setOwnerId(null);
    $this->setType('ProductOffer');
    $this->setSum(0);
    $this->setName('');
    $this->setPrice(0);
    $this->setCount(1);
    $this->setUrl('');
    $this->setImage('');
    $this->setArticul('');
    $this->setProductGuid(null);
    $this->setOfferGuid(null);
  }

  public function calcSum()
  {
    $sum = $this->getPrice() * $this->getCount();
    $this->setSum($sum);
  }
}