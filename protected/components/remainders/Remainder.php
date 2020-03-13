<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Remainder
{
  /**
   * @var int
   */
  protected $amount;

  /**
   * @var ProductOffer
   */
  protected $offer;

  /**
   * @var Warehouse
   */
  protected $warehouse;

  /**
   * Remainder constructor.
   *
   * @param $amount
   * @param ProductOffer|BOffer $offer
   * @param \argilla\modules\remainder\models\Warehouse $warehouse
   */
  public function __construct($amount, $offer, \argilla\modules\remainder\models\Warehouse $warehouse)
  {
    $this->amount = $amount;
    $this->offer = $offer;
    $this->warehouse = $warehouse;
  }

  public function getAmount()
  {
    return $this->amount;
  }

  public function getOffer()
  {
    return $this->offer;
  }

  public function getWarehouse()
  {
    return $this->warehouse;
  }
}