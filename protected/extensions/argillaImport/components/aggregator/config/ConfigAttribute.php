<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ConfigAttribute implements InterfaceConfigAttribute
{
  protected $index;

  protected $attribute;

  public function __construct($attribute, $index)
  {
    $this->attribute = $attribute;
    $this->index = $index;
  }

  public function getAttribute()
  {
    return $this->attribute;
  }

  public function getIndex()
  {
    return $this->index;
  }

  public function getProperties()
  {
    return array();
  }
}