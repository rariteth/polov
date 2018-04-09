<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf\api;

use argilla\order\interfaces\IProduct;
use DateTime;

class OrderBundle
{
  /**
   * @var DateTime
   */
  private $orderCreationDate;

  private $customerDetails;

  private $cartItems;

  /**
   * @param DateTime $orderCreationDate
   */
  public function setOrderCreationDate(DateTime $orderCreationDate)
  {
    $this->orderCreationDate = $orderCreationDate;
  }

  /**
   * @param mixed $customerDetails
   */
  public function setCustomerDetails($customerDetails)
  {
    $this->customerDetails = $customerDetails;
  }

  static function createByOrder(\argilla\order\domains\Order $order)
  {
    $instance = new static();
    $instance->setOrderCreationDate($order->getCreatedAt());

    foreach($order->getProducts() as $product)
    {
      $instance->addCartItems($product);
    }

    if( !empty($order->getDelivery()->getSum()) )
    {
      $instance->cartItems[] = [
        'positionId' => 'delivery',
        'name' => 'Доставка',
        'quantity' => [
          '_' => 1,
          'measure' => 'штук',
        ],
        'itemAmount' => (int)($order->getDelivery()->getSum() * 100),
        'itemPrice' => (int)($order->getDelivery()->getSum() * 100),
        'itemCode' => 'delivery',
      ];
    }

    return $instance;
  }

  public function addCartItems(IProduct $product)
  {
    $this->cartItems[] = [
      'positionId' => $product->getId(),
      'name' => \CHtml::encode($product->getName()),
      'quantity' => [
        '_' => $product->getCount(),
        'measure' => 'штук',
      ],
      'itemAmount' => (int)($product->getSum() * 100),
      'itemPrice' => (int)($product->getPrice() * 100),
      'itemCode' => $product->getOwnerId()
    ];
  }

  /**
   * @return array
   */
  public function toArray()
  {
    $data = [
      'orderCreationDate' => $this->orderCreationDate->getTimestamp(),
      'cartItems' => $this->cartItems
    ];

    if( !empty($this->customerDetails) )
      $data['customerDetails'] = $this->customerDetails;

    return $data;
  }
}