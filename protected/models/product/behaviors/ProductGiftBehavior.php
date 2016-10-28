<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class ProductGiftBehavior
 * @property Product $owner
 */
class ProductGiftBehavior extends SBehavior
{
  protected $gifts;

  public function hasGifts()
  {
    return $this->owner->gift;
  }

  /**
   * @return Product[]
   * @throws CHttpException
   */
  public function getGifts()
  {
    if( is_null($this->gifts) )
    {
      $association = $this->owner->getAssociationForMe('Gift');
      $association->setModelName('Product');
      $productList = $association->getList();

      foreach($productList->getDataProvider()->getData() as $product)
      {
        if( $product->isSetOffers(false) )
          $this->gifts[] = $product;
      }
      $this->gifts = $productList->getDataProvider()->getData();
    }

    return $this->gifts;
  }

  public function getGiftPrice()
  {
    $price = 0;
    foreach($this->getGifts() as $product)
    {
      $price += $product->getPrice();
    }

    return $price;
  }
}