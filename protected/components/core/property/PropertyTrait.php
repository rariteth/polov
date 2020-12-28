<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\property;

trait PropertyTrait
{
  private $properties;

  public function setProperty($property)
  {
    $this->properties[$property] = $property;
  }

  public function setPropertyValue($property, $value)
  {
    $this->properties[$property] = $value;
  }

  public function is($property)
  {
    return isset($this->properties[$property]);
  }

  public function getProperty($property, $default = null)
  {
    return $this->is($property) ? $this->properties[$property] : $default;
  }
}