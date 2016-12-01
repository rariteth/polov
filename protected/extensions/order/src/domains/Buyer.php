<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\domains;

class Buyer extends \argilla\order\entity\Buyer
{
  public function __construct()
  {
    $this->setId(null);
    $this->setName('');
    $this->setEmail('');
    $this->setPhone('');
    $this->setIp(0);
  }
}