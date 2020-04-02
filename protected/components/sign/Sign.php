<?php

namespace argilla\core\sign;

use argilla\core\traits\Singleton;

/**
 * Class Sign
 * @package argilla\core\sign
 * @method static self getInstance()
 */
class Sign
{
  use Singleton;

  private $salt;

  public function setSalt(string $salt)
  {
    $this->salt = $salt;
  }

  public function sign($message)
  {
    return md5($message.$this->salt.'1234554312341345243421543214');
  }

  public function validateSign($message, $sign): bool
  {
    return $this->sign($message) == $sign;
  }

  private function getSalt()
  {
    if( is_null($this->salt) )
      $this->salt = env('APP_SALT');

    return $this->salt;
  }
}