<?php
namespace argilla\modules\paymentSystem\components\order;

use argilla\modules\paymentSystem\abstracts\order\CurrencyInterface;
use argilla\modules\paymentSystem\abstracts\order\MoneyInterface;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderPaymentInterface;
use argilla\modules\paymentSystem\components\Money;
use argilla\modules\paymentSystem\components\Quantity;
use argilla\order\entity\Order;
use argilla\order\entity\Product;
use argilla\order\repository\OrderRepository;

class PayableOrder implements PayableOrderInterface
{
  protected $order;

  protected $currency;

  public function __construct(Order $order)
  {
    $this->order = $order;
  }

  public function getSiteOrderId(): string
  {
    return $this->order->getId();
  }

  public function getPaymentSystemOrderId(): string
  {
    return $this->order->getExternalId();
  }

  public function setPaymentSystemOrderId($id): void
  {
    $this->order->setExternalId($id);
    $orderRepository = new OrderRepository();
    $orderRepository->updateOrder($this->order);
  }

  public function getSum(): MoneyInterface
  {
    return new Money($this->order->getTotalSum(), $this->getCurrency());
  }

  public function getCreatedAt(): \DateTime
  {
    return $this->order->getCreatedAt();
  }

  public function getLines(): array
  {
    return array_map(function (Product $product) {
      $line = new PayableOrderLine(
        $product->getName(),
        new Money($product->price, $this->getCurrency()),
        new Quantity((float) $product->getCount())
      );

      $line->setId($product->getOwnerId());
      return $line;
    }, $this->order->products);
  }

  public function getCurrency(): ?CurrencyInterface
  {
    return $this->currency;
  }

  public function setCurrency(CurrencyInterface $currency): self
  {
    $this->currency = $currency;

    return $this;
  }

  public function getPayment(): PayableOrderPaymentInterface
  {
    return new PayableOrderPayment($this, $this->order->getPayment());
  }
}