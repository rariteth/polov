<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\export\soap;

class SoapConfig
{
  private $soupUrl = 'http://194.190.8.221:15875/UT_NEW_BAD/ws/Orders?wsdl';

  private $login = 'WS';

  private $password = '1';

  /**
   * @return string
   */
  public function getSoupUrl()
  {
    return $this->soupUrl;
  }

  /**
   * @param string $soupUrl
   */
  public function setSoupUrl($soupUrl)
  {
    $this->soupUrl = $soupUrl;
  }

  /**
   * @return string
   */
  public function getLogin()
  {
    return $this->login;
  }

  /**
   * @param string $login
   */
  public function setLogin($login)
  {
    $this->login = $login;
  }

  /**
   * @return string
   */
  public function getPassword()
  {
    return $this->password;
  }

  /**
   * @param string $password
   */
  public function setPassword($password)
  {
    $this->password = $password;
  }
}