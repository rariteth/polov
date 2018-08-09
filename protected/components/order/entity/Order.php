<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\entity;

use argilla\order\domains\Payment;
use argilla\order\factory\ConfigurationTrait;
use argilla\order\interfaces\IBuyer;
use argilla\order\interfaces\IOrderDelivery;
use argilla\order\interfaces\IOrder;
use argilla\order\interfaces\IPayment;
use argilla\order\interfaces\IProduct;
use argilla\order\interfaces\IStatus;

use Arr;

class Order implements IOrder
{
  use ConfigurationTrait;

  const TYPE_FAST = 'fast';

  const TYPE_FAVORITES = 'favorites';

  const TYPE_REQUEST = 'request';

  const TYPE_FULL = 'basket';

  const TYPE_YANDEX = 'market';

  const TYPE_WIKIMART = 'wikimart';

  const TYPE_ACTIVIZM = 'activizm';

  const TYPE_ADMITAD = 'admitad';

  const TYPE_ACTIONPAY = 'actionpay';

  const TYPE_ADVERTISE = 'advertise';

  /** @var integer */
  protected $id;

  /** @var  integer */
  protected $operatorId;

  /** @var string */
  protected $externalId;

  /** @var string */
  protected $type;

  /** @var float */
  protected $sum;

  /** @var \DateTime */
  protected $createdAt;

  /** @var string */
  protected $comment;

  /** @var string */
  protected $managerComment;

  /** @var IProduct[] */
  protected $products;

  /** @var IBuyer */
  protected $buyer;

  /** @var IOrderDelivery */
  protected $delivery;

  /** @var IPayment */
  protected $payment;

  /** @var IStatus */
  protected $status;

  /** @var array $customFields - набор произвольныех полей по которым не требуется выборка */
  protected $customFields;

  /**
   * @return int
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param int $id
   *
   * @return Order
   */
  public function setId($id)
  {
    $this->id = $id;

    return $this;
  }

  /**
   * @param $id
   *
   * @return $this
   */
  public function setOperatorId($id)
  {
    $this->operatorId = (int)$id;

    return $this;
  }

  /**
   * @return int
   */
  public function getOperatorId()
  {
    return $this->operatorId;
  }

  /**
   * @return string
   */
  public function getExternalId()
  {
    return $this->externalId;
  }

  /**
   * @param string $externalId
   *
   * @return Order
   */
  public function setExternalId($externalId)
  {
    $this->externalId = $externalId;

    return $this;
  }

  /**
   * @return IProduct[]
   */
  public function getProducts()
  {
    return $this->products;
  }

  /**
   * @param IProduct[] $products
   *
   * @return $this
   */
  public function setProducts(array $products)
  {
    $this->products = $products;

    return $this;
  }

  /**
   * @param IProduct $product
   *
   * @return $this
   */
  public function addProduct(IProduct $product)
  {
    $this->products[] = $product;

    return $this;
  }

  /**
   * @return IStatus
   */
  public function getStatus()
  {
    return $this->status;
  }

  /**
   * @param IStatus $status
   */
  public function setStatus($status)
  {
    $this->status = $status;
  }

  /**
   * @return mixed
   */
  public function getManagerComment()
  {
    return $this->managerComment;
  }

  /**
   * @param string $managerComment
   *
   * @return $this
   */
  public function setManagerComment($managerComment)
  {
    $this->managerComment = $managerComment;

    return $this;
  }

  /**
   * @return string
   */
  public function getComment()
  {
    return $this->comment;
  }

  /**
   * @param string $comment
   *
   * @return $this
   */
  public function setComment($comment)
  {
    $this->comment = $comment;

    return $this;
  }

  /**
   * @return IBuyer
   */
  public function getBuyer()
  {
    return $this->buyer;
  }

  /**
   * @param IBuyer $buyer
   *
   * @return $this
   */
  public function setBuyer(IBuyer $buyer)
  {
    $this->buyer = $buyer;

    return $this;
  }

  /**
   * @return IOrderDelivery
   */
  public function getDelivery()
  {
    return $this->delivery;
  }

  /**
   * @param IOrderDelivery $delivery
   *
   * @return $this
   */
  public function setDelivery(IOrderDelivery $delivery)
  {
    $this->delivery = $delivery;

    return $this;
  }

  /**
   * @return Payment
   */
  public function getPayment()
  {
    return $this->payment;
  }

  /**
   * @param IPayment $payment
   */
  public function setPayment(IPayment $payment)
  {
    $this->payment = $payment;
  }

  /**
   * @param \DateTime $dateTime
   */
  public function setCreatedAt(\DateTime $dateTime)
  {
    $this->createdAt = $dateTime;
  }

  /**
   * @return \DateTime
   */
  public function getCreatedAt()
  {
    return $this->createdAt;
  }

  /**
   * @return float
   */
  public function getSum()
  {
    return $this->sum;
  }

  /**
   * @param string $sum
   *
   * @return $this
   */
  public function setSum($sum)
  {
    $this->sum = (float)$sum;

    return $this;
  }

  /**
   * @return string
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @param string $type
   *
   * @return $this
   */
  public function setType($type)
  {
    $this->type = $type;

    return $this;
  }

  /**
   * Произвольное занчение
   *
   * @param string $field
   * @param array|string $value
   */
  public function setCustomField($field, $value)
  {
    $this->customFields[$field] = $value;
  }

  /**
   * Возвращает поле $field
   *
   * @param string $field
   *
   * @return string|array
   */
  public function getCustomField($field)
  {
    return Arr::get($this->customFields, $field);
  }

  /**
   * @return array
   */
  public function getCustomFields()
  {
    return $this->customFields;
  }

  /**
   * @param $customFields
   */
  public function setCustomFields($customFields)
  {
    $this->customFields = $customFields;
  }
}