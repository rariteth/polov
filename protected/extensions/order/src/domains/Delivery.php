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
    $this->setTypeId(0);
    $this->setAddress('');
    $this->setSum(0);
    $this->setFree(false);
  }

  /**
   * @return bool
   */
  public function isEmpty()
  {
    return empty($this->getTypeId());
  }

  /**
   * Показывть ли доставку
   * @return bool
   */
  public function isShow()
  {
    if( $this->isEmpty() )
      return false;

    if( !$this->isFree() && empty($this->getSum()) )
      return false;

    return true;
  }
}