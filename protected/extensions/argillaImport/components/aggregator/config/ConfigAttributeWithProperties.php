<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ConfigAttributeWithProperties extends ConfigAttribute implements InterfaceConfigAttribute
{
  protected $properties;

  public function __construct($attribute, $index, array $properties)
  {
    parent::__construct($attribute, $index);

    $this->properties = $properties;
  }

  public function getProperties()
  {
    return $this->properties;
  }
}