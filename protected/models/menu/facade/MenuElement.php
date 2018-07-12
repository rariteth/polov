<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.menu.facade.MenuElementList');

class MenuElement implements ArrayAccess
{
  /**
   * @var MenuItem
   */
  protected $item;

  private $itemsList;

  protected $visible = true;

  protected $active = false;

  private $_label;

  public function __construct(IMenuItem $item)
  {
    $this->item = $item;
    $this->itemsList = new MenuElementList($item);
  }

  public function offsetExists($offset)
  {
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
    else
    {
      switch($offset)
      {
        case 'items':
          return $this->items()->getList();
          break;
      }
    }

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
    throw new RuntimeException('Объект '.$offset.' закрыт для удаления');
  }

  /**
   * @return MenuElementList
   */
  public function items()
  {
    return $this->itemsList;
  }

  public function getLabel()
  {
    if( is_null($this->_label) )
      return $this->item->getName();

    return $this->_label;
  }


  public function setLabel($label)
  {
    return $this->_label = $label;
  }

  public function getUrl($normalize = false)
  {
    $url = $this->item->getMenuUrl();

    return $normalize ? CHtml::normalizeUrl($url) : $url;
  }

  public function getCssClass()
  {
    if( $this->item instanceof MenuItem)
      return $this->item->getCssClass();

    return '';
  }

  public function getSysname()
  {
    return $this->item->getSysname();
  }
}