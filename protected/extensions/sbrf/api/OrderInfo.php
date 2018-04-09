<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\sbrf\api;

use stdClass;

class OrderInfo
{
  private $orderStatus;

  private $orderNumber;

  private $pan;

  private $expiration;

  private $cardholderName;

  private $amount;

  private $currency;

  private $approvalCode;

  private $authCode;

  private $ip;

  private $date;

  private $actionCodeDescription;

  /**
   * @param stdClass $std
   *
   * @return OrderInfo
   */
  static function createFromStd(stdClass $std)
  {
    $instance = new static();

    $instance->orderStatus = new OrderStatus($std->orderStatus);
    $instance->orderNumber = $std->orderNumber;
    $instance->pan = $std->pan;
    $instance->expiration = $std->expiration;
    $instance->cardholderName = $std->cardholderName;
    $instance->amount = $std->amount;
    $instance->currency = $std->currency;
    $instance->approvalCode = $std->approvalCode;
    $instance->authCode = $std->authCode;
    $instance->ip = $std->ip;
    $instance->date = $std->date;
    $instance->actionCodeDescription = $std->actionCodeDescription;

    return $instance;
  }

  /**
   * @return OrderStatus
   */
  public function getOrderStatus()
  {
    return $this->orderStatus;
  }

  /**
   * @return mixed
   */
  public function getOrderNumber()
  {
    return $this->orderNumber;
  }

  /**
   * @return mixed
   */
  public function getPan()
  {
    return $this->pan;
  }

  /**
   * @return mixed
   */
  public function getExpiration()
  {
    return $this->expiration;
  }

  /**
   * @return mixed
   */
  public function getCardholderName()
  {
    return $this->cardholderName;
  }

  /**
   * @return mixed
   */
  public function getAmount()
  {
    return $this->amount;
  }

  /**
   * @return mixed
   */
  public function getCurrency()
  {
    return $this->currency;
  }

  /**
   * @return mixed
   */
  public function getApprovalCode()
  {
    return $this->approvalCode;
  }

  /**
   * @return mixed
   */
  public function getAuthCode()
  {
    return $this->authCode;
  }

  /**
   * @return mixed
   */
  public function getIp()
  {
    return $this->ip;
  }

  /**
   * @return mixed
   */
  public function getDate()
  {
    return $this->date;
  }

  /**
   * @return mixed
   */
  public function getActionCodeDescription()
  {
    return $this->actionCodeDescription;
  }
}