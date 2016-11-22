<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

class ProductItem extends \argilla\ext\order\entity\ProductItem
{
  public function __construct()
  {
    $this->setPk('');
    $this->setName('');
    $this->setType('');
    $this->setAmount('');
    $this->setPrice('');
    $this->setValue('');
  }
}