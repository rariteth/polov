<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\order\domains\Order;

interface CreditSystemInterface
{
  /**
   * @return string
   */
  public function getName();

  public function setConfig(AbstractCreditSystemConfig $config);

  public function setOrder(Order $order);

  public function render();
}