<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

use argilla\ext\order\interfaces\IBuyer;

class Buyer implements IBuyer
{
  /** @var  integer */
  private $id;

  /** @var  string */
  private $name;

  /** @var  string */
  private $email;

  /** @var  string */
  private $phone;

  /** @var  string */
  private $ip;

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
}