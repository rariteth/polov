<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\property;

interface IProperty
{
  public function setProperty($property);

  public function setPropertyValue($property, $value);

  public function is($property);

  public function getProperty($property);
}