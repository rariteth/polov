<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\basket\interfaces;

interface InterfaceBasketElement
{
  /**
   * @return float
   */
  public function getPrice();

  /**
   * @return float
   */
  public function getPriceOld();

  /**
   * @return float
   */
  public function getPriceWithDiscount();

  /**
   * @return float
   */
  public function getPriceOldWithDiscount();

  /**
   * @return float
   */
  public function getDiscountPercent();
}