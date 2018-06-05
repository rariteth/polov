<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\domains;

class Delivery extends \argilla\order\entity\Delivery
{
  public function __construct()
  {
    $this->setTypeId(0);
    $this->setAddress('');
    $this->setPrice(0);
    $this->setFree(false);
    $this->setName('');
    $this->setDistance(0);
    $this->valid();
  }

  /**
   * Показывть ли доставку
   * @return bool
   */
  public function isShow()
  {
    if( $this->isEmpty() )
      return false;

    if( !$this->isFree() && empty($this->getPrice()) )
      return false;

    return true;
  }
}