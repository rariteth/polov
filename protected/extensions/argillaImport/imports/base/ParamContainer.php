<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParamContainer
{
  const CHECKBOX = 'checkbox';

  const TEXT = 'text';

  protected $name;

  protected $type;

  protected $value;

  public function __construct($name, $type = self::CHECKBOX, $section = 0)
  {
    $this->name = $name;
    $this->type = $type;
  }

  public function getName()
  {
    return $this->name;
  }

  public function getType()
  {
    return $this->type;
  }

  public function getValue()
  {
    return $this->value;
  }

  public function setValue($value)
  {
    $this->value = $value;
  }

  public function __toString()
  {
    return $this->name.'@type:'.$this->type;
  }

  public function toString()
  {
    return $this->__toString();
  }

  static function crateByString($string)
  {

  }
}