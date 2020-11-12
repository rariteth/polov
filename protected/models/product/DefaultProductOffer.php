<?php
class DefaultProductOffer extends ProductOffer
{
  public function tableName()
  {
    return '{{product_offer}}';
  }

  public function configure(Product $product)
  {
    $this->setProduct($product);
    $this->id = $product->id;
    $this->name = $product->name;
    $this->price = $product->getPrice();
    $this->price_old = $product->getPriceOld();
    $this->dump = $product->dump;
  }

  public function getPrice()
  {
    return $this->product->getPrice();
  }

  public function getPriceOld()
  {
    return $this->product->getPriceOld();
  }

  /** Заглушка для работы корзины */
  public function findByPk($pk,$condition='',$params=array())
  {
    $this->id = $pk;
    $this->product_id = $pk;
    $this->setProduct($this->product);

    return $this;
  }
}