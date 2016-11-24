<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

/**
 * Class Order
 * @package argilla\ext\order\domains
 * @method Delivery getDelivery()
*/
class Order extends \argilla\ext\order\entity\Order
{
  public function __construct()
  {
    $this->setId(null);
    $this->setExternalId('');
    $this->setType(static::TYPE_FULL);
    $this->setSum(0);
    $this->setCreatedAt(new \DateTime());
    $this->setComment('');
    $this->setManagerComment('');

    $this->setStatus(new Status());
    $this->setDelivery(new Delivery());
    $this->setPayment(new Payment());
    $this->setBuyer(new Buyer());
    $this->setProducts([]);
  }

  public function calcSum()
  {
    $sum = array_reduce($this->getProducts(), function($sum, $product) {
      $sum += $product->getPrice() * $product->getCount();
      return $sum;
    }, 0);
    $this->setSum($sum);
  }

  public function getTotalSum()
  {
    return $this->getSum() + $this->getDelivery()->getSum();
  }

  public function setExternal($type, $id)
  {
    return $this->setType($type)->setExternalId($id);
  }

  public function isCanceled()
  {
    return $this->getStatus()->getId() == Status::ORDER_STATUS_CANCEL;
  }

  public function delete()
  {
    $this->getStatus()->setStatusDeleted(1);
  }

  public function cancel()
  {
    $this->getStatus()->setId(Status::ORDER_STATUS_CANCEL);
  }

  /**
   * @return float
   */
  public function getDiscount()
  {
    $discount = 0;
    foreach($this->getProducts() as $product)
    {
      $discount += $product->getDiscount();
    }

    return $discount;
  }
}