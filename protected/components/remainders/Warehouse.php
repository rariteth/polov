<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Warehouse
{
  protected $id;

  protected $siteName;

  protected $name;

  public function __construct($id, $name, $siteName = '')
  {
    $this->id = $id;
    $this->name = $name;
    $this->siteName = $siteName;
  }

  public function getId()
  {
    return $this->id;
  }

  public function getName()
  {
    return $this->name;
  }
}