<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf;

class Config
{
  const CURRENCY_RUB = 643;

  private $debugMode;

  private $login;

  private $password;

  private $returnUrl;

  private $descriptionTemplate;

  /**
   * @return mixed
   */
  public function getLogin()
  {
    return $this->login;
  }

  /**
   * @param mixed $login
   */
  public function setLogin($login)
  {
    $this->login = $login;
  }

  /**
   * @return mixed
   */
  public function getPassword()
  {
    return $this->password;
  }

  /**
   * @param mixed $password
   */
  public function setPassword($password)
  {
    $this->password = $password;
  }

  /**
   * @return mixed
   */
  public function isDebugMode()
  {
    return $this->debugMode;
  }

  /**
   * @param mixed $debugMode
   */
  public function setDebugMode($debugMode)
  {
    $this->debugMode = $debugMode;
  }

  /**
   * @return int - по стандарту ISO 4217
   */
  public function getCurrency()
  {
    return self::CURRENCY_RUB;
  }

  /**
   * @return mixed
   */
  public function getReturnUrl()
  {
    return $this->returnUrl;
  }

  /**
   * @param mixed $returnUrl
   */
  public function setReturnUrl($returnUrl)
  {
    $this->returnUrl = $returnUrl;
  }

  /**
   * @param $orderId
   *
   * @return mixed
   */
  public function getDescriptionTemplate($orderId)
  {
    return strtr($this->descriptionTemplate, ['{orderId}' => $orderId]);
  }

  /**
   * @param mixed $descriptionTemplate
   */
  public function setDescriptionTemplate($descriptionTemplate)
  {
    $this->descriptionTemplate = $descriptionTemplate;
  }
}