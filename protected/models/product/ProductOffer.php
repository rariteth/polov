<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE

 * @method static ProductOffer model($class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property string $price
 * @property string $price_old
 * @property string $sync_id
 * @property Product|null $product
 *
 * @mixin FCollectionElementBehavior
 * @mixin ProductOfferParametersBehavior
 */
class ProductOffer extends FActiveRecord
{
  public function behaviors()
  {
    return array(
      'collectionElement' => array('class' => 'FCollectionElementBehavior'),
      'price' => array('class' => 'ProductPriceBehavior'),
      'offerParameters' => array('class' => 'ProductOfferParametersBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'product' => array(self::HAS_ONE, 'Product', array('id' => 'product_id')),
    );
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
   * @return string
   */
  public function getShortName()
  {
    $name = null;

    if( $this->asa('offerParameters') )
      $name = implode(' ', $this->getOfferNameArray());

    return $name;
  }

  public function getName()
  {
      return $this->product->getName();
  }

  public function innerCollectionItems()
  {
    return $this->product->innerCollectionItems();
  }

  public function getShortNamePart($part = 1)
  {
    $part = $part - 1;

    $nameArray = array();

    if( $this->asa('offerParameters') )
      $nameArray = $this->getOfferNameArray();

    return Arr::get($nameArray, $part);
  }
}