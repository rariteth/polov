<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\domains;

/**
 * Class Order
 * @package argilla\order\domains
 * @method Delivery getDelivery()
*/
class Order extends \argilla\order\entity\Order implements \JsonSerializable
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
    $this->setCustomFields([]);
  }

  public function calcSum()
  {
    $sum = array_reduce($this->getProducts(), function ($sum, $product)
    {
      $sum += ($product->getPrice() - $product->getDiscount()) * $product->getCount();

      return $sum;
    }, 0);
    $this->setSum($sum);
  }

  public function getTotalSum()
  {
    return $this->getSum() + $this->getDelivery()->getPrice();
  }

  public function setExternal($type, $id)
  {
    return $this->setType($type)->setExternalId($id);
  }

  public function isExternalOrder()
  {
    return in_array($this->getType(), [static::TYPE_YANDEX, static::TYPE_WIKIMART, static::TYPE_ACTIVIZM]);
  }

  public function isDelivery()
  {
    return (int)$this->getStatus()->getId() == Status::ORDER_STATUS_DELIVERY;
  }

  public function isCanceled()
  {
    return (int)$this->getStatus()->getId() === Status::ORDER_STATUS_CANCEL;
  }

  public function isCompleted()
  {
    return (int)$this->getStatus()->getId() === Status::ORDER_STATUS_COMPLETE;
  }

  public function delete()
  {
    $this->getStatus()->setStatusDeleted(1);
  }

  public function cancel()
  {
    $this->getStatus()->setId(Status::ORDER_STATUS_CANCEL);
  }

  public function complete()
  {
    $this->getStatus()->setId(Status::ORDER_STATUS_COMPLETE);
  }

  /**
   * @return float
   */
  public function getDiscount()
  {
    $discount = 0;
    foreach($this->getProducts() as $product)
    {
      $discount += $product->getDiscount() * $product->getCount();
    }

    return $discount;
  }

  public function jsonSerialize()
  {
    return [
      'id' => $this->getId(),
      'type' => $this->getType(),
      'sum' => $this->getTotalSum(),
      'products' => $this->getProducts()
    ];
  }
}