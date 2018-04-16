<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\api\elements;

class RertailCrmStoreRemainder implements \JsonSerializable
{
  protected $code;

  protected $available;

  protected $purchasePrice;

  /**
   * @return mixed
   */
  public function getCode()
  {
    return $this->code;
  }

  /**
   * @param mixed $code
   */
  public function setCode($code)
  {
    $this->code = $code;
  }

  /**
   * @return mixed
   */
  public function getAvailable()
  {
    return $this->available;
  }

  /**
   * @param mixed $available
   */
  public function setAvailable($available)
  {
    $available = intval($available);
    if( $available < 0 )
      $available = 0;

    $this->available = $available;
  }

  /**
   * @return mixed
   */
  public function getPurchasePrice()
  {
    return $this->purchasePrice;
  }

  /**
   * @param mixed $purchasePrice
   */
  public function setPurchasePrice($purchasePrice)
  {
    $this->purchasePrice = $purchasePrice;
  }

  function jsonSerialize()
  {
    $data = [];

    if( $this->code )
      $data['code'] = $this->code;

    if( $this->available )
      $data['available'] = $this->available;

    if( $this->purchasePrice )
      $data['purchasePrice'] = $this->purchasePrice;

    return $data;
  }
}