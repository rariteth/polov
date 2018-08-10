<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\entity;

use argilla\order\factory\ConfigurationTrait;
use argilla\order\interfaces\IBuyer;

class Buyer implements IBuyer
{
  use ConfigurationTrait;

  /** @var  integer */
  protected $id;

  /** @var  string */
  protected $name;

  /** @var  string */
  protected $email;

  /** @var  string */
  protected $phone;

  /** @var  string */
  protected $ip;

  /** @var string */
  protected $guid;

  /**
   * @return int
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param int $id
   *
   * @return $this
   */
  public function setId($id)
  {
    $this->id = $id;

    return $this;
  }

  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param string $name
   *
   * @return Buyer
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @return string
   */
  public function getEmail()
  {
    return $this->email;
  }

  /**
   * @param string $email
   *
   * @return Buyer
   */
  public function setEmail($email)
  {
    $this->email = $email;

    return $this;
  }

  /**
   * @return string
   */
  public function getPhone()
  {
    return $this->phone;
  }

  /**
   * @param string $phone
   *
   * @return Buyer
   */
  public function setPhone($phone)
  {
    $this->phone = $phone;

    return $this;
  }

  /**
   * @return string
   */
  public function getIp()
  {
    return $this->ip;
  }

  /**
   * @param string $ip
   *
   * @return $this
   */
  public function setIp($ip)
  {
    $this->ip = $ip;

    return $this;
  }

  /**
   * @return string
   */
  public function getGuid()
  {
    return $this->guid;
  }

  /**
   * @param string $guid
   */
  public function setGuid($guid)
  {
    $this->guid = $guid;
  }

}