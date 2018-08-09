<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\interfaces;

interface IBuyer
{
  /**
   * @return integer|null
   */
  public function getId();

  /**
   * @return string | null
   */
  public function getName();

  /**
   * @return string | null
   */
  public function getEmail();

  /**
   * @return string | null
   */
  public function getPhone();

  /**
   * @return string
   */
  public function getIp();

  public function setId($id);

  public function setName($name);

  public function setEmail($email);

  public function setPhone($phone);

  public function setIp($ip);

  public function getGuid();

  public function setGuid($guid);
}