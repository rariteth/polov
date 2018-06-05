<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime;

class OnTimeConfig
{
  private $user;

  private $token;

  public function __construct($user, $password)
  {
    $this->user = $user;
    $this->token = $this->createToken($password);
  }

  static public function loadFromFile($path = '/protected/config/ontime.php')
  {
    $fullPath = \GlobalConfig::instance()->rootPath.$path;
    $config = require $fullPath;
    $login = $config['user'];
    $password = $config['password'];

    return new static($login, $password);
  }

  /**
   * @return mixed
   */
  public function getUser()
  {
    return $this->user;
  }

  /**
   * @return mixed
   */
  public function getToken()
  {
    return $this->token;
  }

  private function createToken($password)
  {
    return md5($password.'|'.date('Y-m-d'));
  }
}