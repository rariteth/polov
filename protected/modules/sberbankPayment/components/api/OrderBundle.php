<?php

namespace argilla\modules\sberbankPayment\components\api;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderLineInterface;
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

  static function createByOrder(PayableOrderInterface $order)
  {
    $instance = new static();
    $instance->setOrderCreationDate($order->getCreatedAt());

    $position = 0;
    foreach($order->getLines() as $line)
    {
      $instance->addCartItems($line, $position);
    }

    return $instance;
  }

  public function addCartItems(PayableOrderLineInterface $line, &$position)
  {
    $this->cartItems[] = [
      'positionId' => $position += 10,
      'name' => \CHtml::encode($line->getName()),
      'quantity' => [
        '_' => $line->getQuantity()->getQuantity(),
        'measure' => $line->getQuantity()->getMeasure(),
      ],
      'itemAmount' => $line->getSum()->getMinimalUnit(),
      'itemPrice' => $line->getPrice()->getMinimalUnit(),
      'itemCode' => $line->getId()
    ];
  }

  public function addDeliveryItem($sum)
  {
    if( !empty($sum) )
    {
      $this->cartItems[] = [
        'positionId' => 'delivery',
        'name' => 'Доставка',
        'quantity' => [
          '_' => 1,
          'measure' => 'штук',
        ],
        'itemAmount' => (int)($sum * 100),
        'itemPrice' => (int)($sum * 100),
        'itemCode' => 'delivery',
      ];
    }
  }

  /**
   * @return array
   */
  public function toArray(): array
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