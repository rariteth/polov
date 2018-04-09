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
      $instance->cartItems[] = //['items' => [ [
        [
        'positionId' => 'delivery',
        'name' => 'Доставка',
          'quantity' => [
            'value' => 1,
            'measure' => 'шт.',
          ],
        'itemAmount' => 1,
        'itemPrice' => $order->getDelivery()->getSum(),
        'itemCode' => 'delivery',
      //]
      ];
    }

    return $instance;
  }

  public function addCartItems(IProduct $product)
  {
    $this->cartItems[] =// ['items' => [
      [
      'positionId' => $product->getId(),
      'name' => \CHtml::encode($product->getName()),
      'quantity' => [
        'value' => $product->getCount(),
        'measure' => 'шт.',
      ],
      'itemAmount' => $product->getSum(),
      'itemPrice' => $product->getPrice(),
      'itemCode' => $product->getOwnerId()
    //]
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