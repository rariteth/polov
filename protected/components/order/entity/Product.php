<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\order\entity;

use argilla\core\property\PropertyJsonTrait;
use argilla\core\property\PropertyTrait;
use argilla\order\factory\ConfigurationTrait;

/**
 * Class Product
 * @property float $price
 * @property float $discount
 * @property float $priceWithDiscount
 * @property float $priceWithoutDiscount
 * @property float $sumWithDiscount
 * @property float $sumWithoutDiscount
 * @property float $discountPercent
 * @property string $comment
 */
class Product implements \JsonSerializable
{
  use ConfigurationTrait;
  use GetSetTrait;
  use PropertyTrait;
  use PropertyJsonTrait;

  /** @var integer */
  protected $id;

  /** @var integer */
  protected $orderId;

  /** @var integer */
  protected $ownerId;

  /** @var string */
  protected $type;

  /** @var string */
  protected $sum;

  /** @var string */
  protected $name;

  /** @var float */
  protected $price;

  /** @var  float */
  protected $discount;

  /** @var integer */
  protected $count;

  /** @var string */
  protected $url;

  /** @var string */
  protected $image;

  /** @var string */
  protected $articul;

  /** @var string */
  protected $guid;

  /**
   * @var ProductItemCollection
   */
  protected $itemCollection;

  /** @var integer */
  protected $partitionId;

  protected $productId;

  protected $unit;

  public function __construct()
  {
    $this->setId(null);
    $this->setOrderId(null);
    $this->setOwnerId(null);
    $this->setType('Product');
    $this->setSum(0);
    $this->setName('');
    $this->setPrice(0);
    $this->setCount(1);
    $this->setUrl('');
    $this->setImage('');
    $this->setArticul('');
    $this->setGuid(null);
    $this->setProductId(null);
    $this->itemCollection = new ProductItemCollection();
    $this->unit = new Unit();
  }

  public function calcSum()
  {
    $sum = $this->getPrice() * $this->getCount();
    $this->setSum($sum);
  }

  public function jsonSerialize()
  {
    return [
      'id' => $this->getOwnerId(),
      'name' => $this->getName(),
      'price' => $this->getPrice(),
      'quantity' => $this->getCount()
    ];
  }

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param integer $id
   *
   * @return $this
   */
  public function setId($id)
  {
    $this->id = (int)$id;

    return $this;
  }

  /**
   * @return int
   */
  public function getOrderId()
  {
    return $this->orderId;
  }

  /**
   * @param int $orderId
   *
   * @return Product
   */
  public function setOrderId($orderId)
  {
    $this->orderId = (int)$orderId;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getSum()
  {
    return $this->sum;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @return mixed
   */
  public function getPrice()
  {
    return $this->price;
  }

  /**
   * @return mixed
   */
  public function getCount()
  {
    return $this->count;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @param mixed $sum
   *
   * @return Product
   */
  public function setSum($sum)
  {
    $this->sum = (float)$sum;

    return $this;
  }

  /**
   * @param mixed $name
   *
   * @return Product
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @param mixed $price
   *
   * @return Product
   */
  public function setPrice($price)
  {
    $this->price = (float)$price;

    return $this;
  }

  /**
   * @param mixed $count
   *
   * @return Product
   */
  public function setCount($count)
  {
    $this->count = (int)$count;

    return $this;
  }

  /**
   * @return float
   */
  public function getDiscount()
  {
    return $this->discount;
  }

  /**
   * @param float $discount
   */
  public function setDiscount($discount)
  {
    $this->discount = (float)$discount;
  }

  /**
   * @return int
   */
  public function getOwnerId()
  {
    return $this->ownerId;
  }

  /**
   * @param int $ownerId
   *
   * @return Product
   */
  public function setOwnerId($ownerId)
  {
    $this->ownerId = (int)$ownerId;

    return $this;
  }

  /**
   * @return string
   */
  public function getUrl()
  {
    return $this->url;
  }

  /**
   * @param string $url
   *
   * @return Product
   */
  public function setUrl($url)
  {
    $this->url = $url;

    return $this;
  }

  /**
   * @return string
   */
  public function getImage()
  {
    return $this->image;
  }

  /**
   * @param string $image
   *
   * @return Product
   */
  public function setImage($image)
  {
    $this->image = $image;

    return $this;
  }

  /**
   * @return string
   */
  public function getArticul()
  {
    return $this->articul;
  }

  /**
   * @param string $articul
   *
   * @return Product
   */
  public function setArticul($articul)
  {
    $this->articul = $articul;

    return $this;
  }

  /**
   * @return string
   */
  public function getGuid()
  {
    return $this->guid;
  }

  /**
   * @param string $guid
   *
   * @return Product
   */
  public function setGuid($guid)
  {
    $this->guid = $guid;

    return $this;
  }

  /**
   * @param mixed $type
   *
   * @return Product
   */
  public function setType($type)
  {
    $this->type = $type;

    return $this;
  }

  /**
   * @return ProductItemCollection
   */
  public function items()
  {
    return $this->itemCollection;
  }
  
  public function getItemsByTypes(array $type)
  {
    return $this->itemCollection->getItemsByType($type);
  }
  
  public function setPartitionId($partitionId)
  {
    $this->partitionId = $partitionId;

    return $this;
  }

  public function getPartitionId()
  {
    return $this->partitionId;
  }

  public function getPriceWithoutDiscount()
  {
    return $this->price;
  }

  public function getSumWithoutDiscount()
  {
    return $this->price * $this->count;
  }

  public function getPriceWithDiscount()
  {
    return $this->price - $this->discount;
  }

  public function getSumWithDiscount()
  {
    return $this->count * $this->priceWithDiscount;
  }

  /**
   * @return mixed
   */
  public function getProductId()
  {
    return $this->productId;
  }

  /**
   * @param mixed $productId
   *
   * @return Product
   */
  public function setProductId($productId)
  {
    $this->productId = $productId;

    return $this;
  }

  public function getUnit(): Unit
  {
    return $this->unit;
  }

  public function setUnit(Unit $unit): void
  {
    $this->unit = $unit;
  }
}