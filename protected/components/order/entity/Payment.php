<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\entity;

use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\order\factory\ConfigurationTrait;
use argilla\order\traits\RetailCrmCodeTrait;

class Payment
{
  use ConfigurationTrait;
  use GetSetTrait;
  use RetailCrmCodeTrait;

  const BUY_ON_CREDIT = 4;

  const RUSSIAN_STANDARD = 5;

  const DIRECT_CREDIT = 7;

  const TYPE_CASH = 1;

  /** Банковский перевод  */
  const NON_CASH = 2;

  /** Банковской картой на сайте */
  const TYPE_CARD = 3;

  const TYPE_CARD_ON_DELIVERY = 8;

  /** Электронные деньги */
  const TYPE_ECASH = 12;

  const STATUS_INVOICED = 'INVOICED';

  const STATUS_NO_PAID = 'NOPAID';

  const STATUS_HOLD = 'HOLD';

  const STATUS_PAID = 'PAID';

  const STATUS_REFUND = 'REFUND';

  const STATUS_FAILED = 'FAILED';

  const STATUS_ERROR = 'ERROR';

  /** @var  integer */
  protected $id;

  /** @var integer */
  protected $typeId;

  /** @var string */
  protected $name;

  /** @var string */
  protected $system;

  /** @var array */
  protected $details = [];

  protected $paymentId;

  /** @var string */
  protected $status;

  protected $amount;

  protected $orderId;

  protected $paidAt;

  protected $comment;

  /** @var PaymentSystemInterface|null */
  protected $paymentSystem;

  protected $order;

  public function isEPay()
  {
    return in_array($this->getTypeId(), [self::TYPE_CARD, self::TYPE_ECASH]);
  }

  public function isCredit()
  {
    return in_array($this->getTypeId(), [self::BUY_ON_CREDIT, self::RUSSIAN_STANDARD, self::DIRECT_CREDIT]);
  }

  /**
   * @param $id
   * @return $this
   */
  public function setId($id)
  {
    $this->id = (int) $id;
    return $this;
  }

  /**
   * @return int
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param integer $typeId
   */
  public function setTypeId($typeId)
  {
    $this->typeId = $typeId;
  }

  /**
   * @return integer $typeId
   */
  public function getTypeId()
  {
    return $this->typeId;
  }

  /**
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string $name
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @return string
   */
  public function getStatus()
  {
    return $this->status;
  }

  /**
   * @param string $status
   * @return Payment
   */
  public function setStatus($status)
  {
    $this->status = $status;
    return $this;
  }

  /**
   * @return string
   */
  public function getSystem()
  {
    return $this->system;
  }

  /**
   * @param string $system
   *
   * @return Payment
   */
  public function setSystem($system)
  {
    $this->system = $system;

    return $this;
  }

  /**
   * @return bool
   */
  public function isEmpty()
  {
    return empty($this->getTypeId());
  }

  /**
   * @return mixed
   */
  public function getPaymentId()
  {
    return $this->paymentId;
  }

  /**
   * @param mixed $paymentId
   *
   * @return Payment
   */
  public function setPaymentId($paymentId)
  {
    $this->paymentId = $paymentId;

    return $this;
  }

  /**
   * @return array
   */
  public function getDetails()
  {
    return $this->details;
  }

  /**
   * @param array $details
   *
   * @return Payment
   */
  public function setDetails($details)
  {
    $this->details = $details;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getAmount()
  {
    return $this->amount;
  }

  /**
   * @param mixed $amount
   *
   * @return Payment
   */
  public function setAmount($amount)
  {
    $this->amount = $amount;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getOrderId()
  {
    return $this->orderId;
  }

  /**
   * @param mixed $orderId
   *
   * @return Payment
   */
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;

    return $this;
  }

  /**
   * @return \DateTime|null
   */
  public function getPaidAt()
  {
    return $this->paidAt;
  }

  /**
   * @param \DateTime|null $paidAt
   *
   * @return Payment
   */
  public function setPaidAt($paidAt)
  {
    $this->paidAt = $paidAt;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getComment()
  {
    return $this->comment;
  }

  /**
   * @param mixed $comment
   *
   * @return Payment
   */
  public function setComment($comment)
  {
    $this->comment = $comment;

    return $this;
  }

  public function getPaymentSystem(): ?PaymentSystemInterface
  {
    return $this->paymentSystem;
  }

  public function setPaymentSystem(PaymentSystemInterface $paymentSystem, Order $order): self
  {
    $this->paymentSystem = $paymentSystem;
    $this->order = $order;

    return $this;
  }

  public function getPaymentRequest(): ?PaymentServiceInterface
  {
    if( !$this->paymentSystem )
      return null;

    $factory = $this->paymentSystem->getPaymentServiceFactory();

    $paymentService = $factory->createPaymentService();

    if($this->order )
      $paymentService->setOrder($factory->buildPayableOrder($this->order));

    return $paymentService;
  }

  public function getPaymentResponse(): ?PaymentInterface
  {
    if( !$this->paymentSystem )
      return null;

    $factory = $this->paymentSystem->getPaymentServiceFactory();

    $payment = $factory->createPayment();

    if($this->order )
      $payment->setOrder($factory->buildPayableOrder($this->order));

    return $payment;
  }
}