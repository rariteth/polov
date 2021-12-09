<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\entity;

use argilla\order\entity\Payment;
use argilla\order\entity\Product;
use argilla\order\entity\Status;
use argilla\order\factory\ConfigurationTrait;
use argilla\order\interfaces\IOrderDelivery;

use Arr;

/**
 * Class Order
 *
 * @property integer $id
 * @property string $externalId
 * @property string $type
 * @property float $sum
 * @property \DateTime $createdAt
 * @property string $comment
 * @property string $managerComment
 * @property \argilla\order\entity\Product[] $products
 * @property Buyer $buyer
 * @property IOrderDelivery $delivery
 * @property Payment $payment
 * @property Status $status
 *
 * @property string $number
 * @property string $statusForUser
 * @property string $paymentStatus
 * @property string $deliveryInfo
 */
class Order implements \JsonSerializable
{
  use ConfigurationTrait;
  use GetSetTrait;

  const TYPE_FAST = 'fast';

  const TYPE_FAVORITES = 'favorites';

  const TYPE_REQUEST = 'request';

  const TYPE_BASKET = 'basket';

  const TYPE_RETAIL = 'retail';

  /** @var integer */
  protected $id;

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

  /** @var \argilla\order\entity\Product[] */
  protected $products;

  /** @var Buyer */
  protected $buyer;

  /** @var IOrderDelivery */
  protected $delivery;

  /** @var Payment */
  protected $payment;

  /** @var Status */
  protected $status;

  /** @var array $customFields - набор произвольныех полей по которым не требуется выборка */
  protected $customFields;

  /** @var string */
  protected $retailCrmId;

  public function __construct()
  {
    $this->id = null;
    $this->setExternalId('');
    $this->setRetailCrmId('');
    $this->setType(static::TYPE_BASKET);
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
    $sum = array_reduce($this->getProducts(), function ($sum, Product $product) {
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
    return !empty($this->getExternalId());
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
  public function setId(int $id)
  {
    $this->id = $id;

    return $this;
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
   * @return \argilla\order\entity\Product[]
   */
  public function getProducts()
  {
    return $this->products;
  }

  /**
   * @param Product[] $products
   *
   * @return $this
   */
  public function setProducts(array $products)
  {
    $this->products = $products;

    return $this;
  }

  /**
   * @param Product $product
   *
   * @return $this
   */
  public function addProduct(Product $product)
  {
    $this->products[] = $product;

    return $this;
  }

  /**
   * @return Status
   */
  public function getStatus()
  {
    return $this->status;
  }

  /**
   * @param Status $status
   */
  public function setStatus($status)
  {
    $this->status = $status;

    return $this;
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
  public function getComment($defauult = '')
  {
    return !empty($this->comment) ? $this->comment : $defauult;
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
   * @return Buyer
   */
  public function getBuyer()
  {
    return $this->buyer;
  }

  /**
   * @param Buyer $buyer
   *
   * @return $this
   */
  public function setBuyer(Buyer $buyer)
  {
    $this->buyer = $buyer;

    return $this;
  }

  /**
   * @return Delivery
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
   * @return \argilla\order\entity\Payment
   */
  public function getPayment()
  {
    return $this->payment;
  }

  /**
   * @param Payment $payment
   */
  public function setPayment(Payment $payment)
  {
    $this->payment = $payment;

    return $this;
  }

  /**
   * @param \DateTime $dateTime
   */
  public function setCreatedAt(\DateTime $dateTime)
  {
    $this->createdAt = $dateTime;

    return $this;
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

    return $this;
  }

  /**
   * @return string
   */
  public function getRetailCrmId(): string
  {
    return $this->retailCrmId;
  }

  /**
   * @param string $retailCrmId
   *
   * @return Order
   */
  public function setRetailCrmId(string $retailCrmId): Order
  {
    $this->retailCrmId = $retailCrmId;

    return $this;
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

    return $this;
  }
}