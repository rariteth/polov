<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PayableOrderProduct implements IPayableOrderProduct
{
  /**
   * @var OrderProduct
   */
  protected $product;

  public function __construct(OrderProduct $product)
  {
    $this->product = $product;
  }

  public function getAmount()
  {
    return $this->product->count;
  }

  public function getName()
  {
    return $this->product->name;
  }

  public function getPrice()
  {
    return $this->product->price;
  }

  public function getSection()
  {
    return '';
  }
}