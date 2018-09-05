<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\entity;

use argilla\order\factory\ConfigurationTrait;

/**
 * Class Product
 *
 * @property float $price
 * @property float $discount
 * @property float $priceWithDiscount
 * @property float $priceWithoutDiscount
 * @property float $sumWithDiscount
 * @property float $sumWithoutDiscount
 * @property float $discountPercent
 */
class Product
{
  use ConfigurationTrait;
  use GetSetTrait;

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
  protected $collection;

  /** @var string */
  protected $category;

  /** @var string */
  protected $guid;

  /**
   * @var ProductItemCollection
   */
  protected $itemCollection;

  /** @var integer */
  protected $partitionId;

  /** @var integer */
  protected $groupId;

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
    $this->id = (int) $id;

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
    $this->orderId = (int) $orderId;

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
    $this->sum = (float) $sum;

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
    $this->price = (float) $price;

    return $this;
  }

  /**
   * @param mixed $count
   *
   * @return Product
   */
  public function setCount($count)
  {
    $this->count = (int) $count;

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
    $this->discount = (float) $discount;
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
    $this->ownerId = (int) $ownerId;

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
    public function getCollection()
    {
        return $this->collection;
    }

    /**
     * @param string $collection
     * @return Product
     */
    public function setCollection($collection)
    {
        $this->collection = $collection;

        return $this;
    }

    /**
     * @return string
     */
    public function getCategory()
    {
        return $this->category;
    }

    /**
     * @param string $category
     * @return Product
     */
    public function setCategory($category)
    {
        $this->category = $category;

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
   *@return Product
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

  public function setPartitionId($partitionId)
  {
    $this->partitionId = $partitionId;

    return $this;
  }

  public function getPartitionId()
  {
    return $this->partitionId;
  }

  public function getGroupId()
  {
      return (int) $this->groupId;
  }

  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;

    return $this;
  }

  public function getPriceWithoutDiscount()
  {
      return $this->price;
  }

  public function getSumWithoutDiscount()
  {
      return $this->sum;
  }

  public function getPriceWithDiscount()
  {
      return $this->price - $this->discount;
  }

  public function getSumWithDiscount()
  {
      return $this->count * $this->priceWithDiscount;
  }

  public function getDiscountPercent()
  {
      if ($this->discount > 0 && $this->priceWithoutDiscount > 0)
        return \PriceHelper::findPercent($this->discount, $this->priceWithoutDiscount, true, 0);

      return 0;
  }

}