<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class ProductOffer
 * @property string $name
 * @property string $price
 * @property string $price_old
 * @property string $sync_id
 * @property Product|null $product
 *
 * @mixin FCollectionElementBehavior
 */
class ProductOffer extends FActiveRecord
{
  protected $parameters;

  public function behaviors()
  {
    return array(
      'collectionElement' => array('class' => 'FCollectionElementBehavior'),
      'price' => array('class' => 'ProductPriceBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'product' => array(self::HAS_ONE, 'Product', array('id' => 'product_id'))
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
    return $this->name;
  }

  public function setProduct(Product $product)
  {
    $this->product = $product;
  }

  public function addParameter($parameter)
  {
    if( !isset($this->parameters) )
      $this->parameters = array();

    $this->parameters[$parameter['param_id']] = $parameter;
  }

  public function getParameters()
  {
    return $this->parameters;
  }

  public function getParameter($parameterId)
  {
    return Arr::get($this->parameters, $parameterId);
  }
}