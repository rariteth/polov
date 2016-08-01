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

  protected $showOnUserTable;

  public function __construct($id, $name, $siteName = '', $showOnUserTable = 0)
  {
    $this->id = $id;
    $this->name = $name;
    $this->siteName = $siteName;
    $this->showOnUserTable = $showOnUserTable;
  }

  public function getId()
  {
    return $this->id;
  }

  public function getName()
  {
    return $this->name;
  }

  public function getSiteName()
  {
    return !empty($this->siteName) ? $this->siteName : $this->getName();
  }

  public function isShowOnUserTable()
  {
    return $this->showOnUserTable;
  }
}