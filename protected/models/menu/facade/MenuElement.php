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

  public function __construct(IMenuItem $item)
  {
    $this->item = $item;
    $this->itemsList = new MenuElementList($item);
  }

  public function offsetExists($offset)
  {
    return true;
  }

  public function offsetGet($offset)
  {
    switch($offset)
    {
      case 'label';
        return $this->getLabel();
      break;
      case 'url':
        return $this->getUrl(false);
      break;
      case 'items':
        return $this->items()->getList();
      break;
    }

    throw new RuntimeException('Не допустимый индекс '.$offset);
  }

  public function offsetSet($offset, $value)
  {
    throw new RuntimeException('Объект закрыт для редактирования');
  }

  public function offsetUnset($offset)
  {
    throw new RuntimeException('Объект закрыт для редактирования');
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
    return $this->item->getName();
  }

  public function getUrl($normalize = true)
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