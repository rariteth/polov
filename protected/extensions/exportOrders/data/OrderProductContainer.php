<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OrderProductContainer
{
  public $id;

  public $catalogId;

  public $name;

  public $price;

  public $sum;

  public $count;

  public $type = 'Товар';

  public function __construct($productData)
  {
    $this->name = $productData['name'];
    $this->price = $productData['price'];
    $this->sum = $productData['sum'];
    $this->count = $productData['count'];

    if( isset($productData['external_id']) )
      $this->id = $productData['external_id'];
  }

  public function setExtendedData($historyData)
  {
    $this->id = $historyData['external_id'];
    $this->catalogId = '';
  }
}