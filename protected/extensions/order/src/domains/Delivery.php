<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

class Delivery extends \argilla\ext\order\entity\Delivery
{
  public function __construct()
  {
    $this->setTypeId(2);
    $this->setAddress('');
    $this->setSum(400);
  }
}