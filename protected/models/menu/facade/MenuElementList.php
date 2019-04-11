<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuElementList
{
  /**
   * @var MenuItem
   */
  protected $item;

  private $itemsList;

  public function __construct(IMenuItem $item)
  {
    $this->item = $item;
  }

  public function isNotEmpty()
  {
    return !$this->isEmpty();
  }

  public function isEmpty()
  {
    return count($this->getList()) == 0;
  }

  /**
   * @return MenuElement[]
   */
  public function getList()
  {
    if( is_null($this->itemsList) )
    {
      $children = $this->item->getChildren();
      if( is_array($children) )
        $this->itemsList = $children;
      else
      {
        $this->itemsList = array_map(function (IMenuItem $item) {
          return MenuElement::createByMenuItem($item);
        }, $children);
      }
    }

    return $this->itemsList;
  }

  /**
   * @param string|array $sysname
   *
   * @return MenuElement[]
   */
  public function getFilteredList($sysname)
  {
    $sysnameList = $this->getSysnameList($sysname);

    $list = [];

    foreach($this->getList() as $item)
    {
      if( in_array($item->getSysname(), $sysnameList) )
        $list[] = $item;
    }

    return $list;
  }

  /**
   * @param string|array $sysname
   *
   * @return MenuElement
   */
  public function getFilteredElement($sysname)
  {
    return Arr::reset($this->getFilteredList($sysname));
  }

  private function getSysnameList($sysname)
  {
    return is_array($sysname) ? $sysname : [$sysname];
  }
}