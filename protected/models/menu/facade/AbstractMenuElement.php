<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\core\property\IProperty;
use argilla\core\property\PropertyTrait;

abstract class AbstractMenuElement implements IMenuElement, ArrayAccess, IProperty
{
  use PropertyTrait;

  protected $active = null;

  public function offsetExists($offset)
  {
    if( $offset == 'active' && $this->active === null )
      return false;

    if( property_exists($this, $offset) )
      return true;
    else if( method_exists($this, 'get'.ucfirst($offset)) )
      return true;

    return false;
  }

  public function offsetGet($offset)
  {
    if( property_exists($this, $offset) )
      return $this->{$offset};
    else if( method_exists($this, 'get'.ucfirst($offset)) )
      return $this->{'get'.ucfirst($offset)}();

    throw new RuntimeException('Не допустимый индекс '.$offset);
  }

  public function offsetSet($offset, $value)
  {
    if( property_exists($this, $offset) )
      return $this->{$offset} = $value;
    else if( method_exists($this, 'set'.ucfirst($offset)) )
      return $this->{'set'.ucfirst($offset)}($value);

    throw new RuntimeException('Объект '.$offset.' закрыт для редактирования');
  }

  public function offsetUnset($offset)
  {
    if( property_exists($this, $offset) )
      return $this->{$offset} = null;

    throw new RuntimeException('Объект '.$offset.' закрыт для удаления');
  }

}