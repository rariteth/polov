<?php
/**
 * @method static ProductOffer model($class = __CLASS__)
 * @property integer $id
 * @property string $name
 * @property string $price
 * @property string $price_old
 * @property string $sync_id
 * @property integer $dump
 * @property Product|null $product
 * @mixin FCollectionElementBehavior
 * @mixin ProductOfferParameterBehavior
 */
class ProductOffer extends SActiveRecord implements argilla\basket\interfaces\InterfaceBasketElement, JsonSerializable, \argilla\basket\interfaces\MinimalOrder
{
  use argilla\basket\traits\PriceTrait;
  use argilla\basket\traits\DiscountPromoCode;
  
  public function behaviors()
  {
    return array(
      'collectionElement' => array('class' => 'FCollectionElementBehavior'),
      'offerParameters' => array('class' => 'ProductOfferParameterBehavior'),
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
  
  /**
   * @return FActiveImage
   * @throws CException
   */
  public function getImage()
  {
    foreach($this->getParameters() as $parameter)
    {
      $dataImageFilter[$parameter->parameterNameId][$parameter->variant['id']] = $parameter->variant['id'];
      
      $this->product->setImageFilter($dataImageFilter);
    }
    
    return $this->product->getImage();
  }
  
  public function getArticul()
  {
    return $this->articul ? $this->articul : $this->product->articul;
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
  
  public function getName()
  {
    return $this->product->getName();
  }
  
  public function isAvailable()
  {
    return $this->dump == ProductDump::AVAILABLE;
  }
  
  public function isNotAvailable()
  {
    return $this->dump == ProductDump::NOT_AVAILABLE;
  }
  
  public function getGetExternalId()
  {
    return $this->sync_id;
  }
  
  public function getBasketButtonIndex()
  {
    return $this->product->getBasketButtonIndex();
  }
  
  public function innerCollectionItems()
  {
    $parameters = $this->convertToCollectionParameters($this->getParameters());
    
    return $parameters;
  }
  
  public function getvalue_in_pack()
  {
    return $this->product->value_in_pack;
  }
  
  public function getunit_in_pack()
  {
    return $this->product->unit_in_pack;
  }
  
  public function getUnit()
  {
    return $this->product->unit;
  }
  
  /**
   * @return array|mixed
   * @throws CException
   */
  public function jsonSerialize()
  {
    $text = $this->name;
    //if( $parameter = $this->getParameter() )
    //$text = $parameter->value;
    if( $parameters = $this->getParameters() )
    {
      $text = implode(' / ', array_map(function (ParameterDto $parameter) {
        return $parameter->value;
      }, $parameters));
    }
    
    return [
      'id' => $this->id,
      'text' => $text,
      'basketData' => Yii::app()->controller->basket->ui->prepareInputData($this, true),
      'price' => $this->getPrice(),
      'oldPrice' => $this->getPriceOld(),
      'disabled' => $this->isNotAvailable(),
      'minValue' => !empty(($minOrder = $this->getMinimalOrder())) ? $minOrder : 1,
      'unitAmount' => !empty(($unitAmount = $this->getUnitAmount())) ? $unitAmount : 1,
      'priceAmountText' => $this->getPriceAmountText(),
    ];
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function getMinimalOrder(): float
  {
    return !empty($this->min_order_count) ? $this->min_order_count : $this->product->getMinimalOrder();
  }
  
  public function getUnitAmount()
  {
    $valueInPack = floatval($this->value_in_pack);
    
    return !empty($valueInPack) ? floatval($valueInPack) : $this->product->getUnitAmount();
  }
  
  public function getPriceAmountText()
  {
    $unit = ViewHelper::unit($this->product->unit);
    $inPack = $this->getUnitAmount();
    $unitInPack = ViewHelper::unit($this->product->unit_in_pack);
    $mainUnit = $unitInPack ? $unitInPack : $unit;
    
    return "В 1 {$unit} = <span> {$inPack} {$mainUnit}</span>";
  }
  
}