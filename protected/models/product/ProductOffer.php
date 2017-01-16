<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * @method static ProductOffer model($class = __CLASS__)
 * @property integer $id
 * @property string $name
 * @property string $price
 * @property string $price_old
 * @property string $sync_id
 * @property integer $dump
 * @property Product|null $product
 * @mixin FCollectionElementBehavior
 * @mixin ProductOfferParametersBehavior
 * @mixin ProductPriceWithPromoCodeBehavior
 */
class ProductOffer extends FActiveRecord implements argilla\basket\interfaces\InterfaceBasketElement
{
  use argilla\basket\traits\PriceTrait;
  use argilla\basket\traits\DiscountPromoCode;

  public function behaviors()
  {
    return array(
      'collectionElement' => array('class' => 'FCollectionElementBehavior'),
      'offerParameters' => array('class' => 'ProductOfferParametersBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'product' => array(self::HAS_ONE, 'Product', array('id' => 'product_id')),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'condition' => $alias.'.visible = 1'
    ];
  }

  public function getImage()
  {
    return $this->product->getImage();
  }

  public function getArticul()
  {
    return $this->product->articul;
  }

  public function getUrl()
  {
    return $this->product->getUrl();
  }

  public function getNovelty()
  {
    return $this->product->novelty;
  }

  public function getSpec()
  {
    return $this->product->spec;
  }

  public function getHeader()
  {
    return $this->getName();
  }

  public function setProduct(Product $product)
  {
    $this->product = $product;
  }

  /**
   * @param string $prefix
   * @param bool $forOperator
   *
   * @return string
   */
  public function getShortName($prefix = '', $forOperator = false)
  {
    $name = null;

    if( $this->asa('offerParameters') )
    {
      $name = $this->getShortNamePart(1);

      if( $forOperator )
        $name .= $this->getShortNamePart(3, '/');

      if( $height = $this->getShortNamePart(2, $prefix) )
      {
        $name = $name.' '.$height;
      }
    }

    return $name;
  }

  public function getName()
  {
    return $this->product->getName();
  }

  public function getShortNamePart($part = 1, $prefix = '')
  {
    $part = $part - 1;

    $nameArray = array();

    if( $this->asa('offerParameters') )
      $nameArray = $this->getOfferNameArray();

    $name = Arr::get($nameArray, $part, '');

    if( !empty($name) )
    {
      $name = $prefix.$name;

      if( $part == 1 )
        $name = '('.$name.')';
    }

    return $name;
  }

  public function isAvailable()
  {
    return $this->dump == 1;
  }

  public function isNotAvailable()
  {
    return $this->dump == 0;
  }

  public function innerCollectionItems()
  {
    $items = $this->product->innerCollectionItems();

    $this->fixGiftAmountForOffers($items);

    if( $shortName = $this->getShortName() )
    {
      $items[] = new FCollectionCustomParameter('Размер', $shortName, 'size');
    }

    return $items;
  }

  public function getGetExternalId()
  {
    return $this->sync_id;
  }

  public function getBasketButtonIndex()
  {
    return $this->product->getBasketButtonIndex();
  }

  /**
   * @param FCollectionCustomParameter[] $items
   */
  private function fixGiftAmountForOffers(array $items)
  {
    foreach($items as $item)
    {
      if( $item->getOrderItemType() == SportivHelper::GIFT_OFFER_TYPE )
        $item->setOrderItemAmount($this->collectionAmount);
    }
  }
}