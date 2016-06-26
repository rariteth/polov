<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ColumnProperty
{
  protected $index;

  protected $attribute;

  protected $properties;

  public function __construct($attribute, $index, $properties = array())
  {
    $this->attribute = $attribute;
    $this->index = $index;
    $this->properties = $properties;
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
    return $this->properties;
  }
}