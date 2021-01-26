<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\core\property\IProperty;

Yii::import('frontend.models.menu.facade.MenuElementList');

class MenuElement extends AbstractMenuElement implements IMenuElement, IProperty
{
  protected $visible = true;

  protected $url;

  protected $id;

  protected $label;

  protected $position;

  protected $items = [];

  /**
   * @var MenuElementList
   */
  protected $itemsList;

  protected $notice;

  /**
   * @return mixed
   */
  public function getNotice()
  {
    return $this->notice;
  }

  /**
   * @param mixed $notice
   */
  public function setNotice($notice)
  {
    $this->notice = $notice;
  }

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }

  /**
   * @param IMenuItem $item
   */
  public static function createByMenuItem(IMenuItem $item)
  {
    $instance = new static();

    $instance->setLabel($item->getName());
    $instance->setUrl($item->getMenuUrl());
    $instance->createItemsList($item);
    $instance->setPropertyValue('sysname', $item->getSysname());
    if( !empty($item->position) )
      $instance->setPosition($item->position);

    if( method_exists($item, 'getCssClass') )
      $instance->setPropertyValue('css', $item->getCssClass());

    $instance->setItems($item->getChildren());

    return $instance;
  }

  /**
   * @param $array
   *
   * @return MenuElement
   */
  public static function createFromArray($array)
  {
    $instance = new static();
    $instance->setLabel($array['label']);

    if( isset($array['url']) )
      $instance->setUrl($array['url']);

    if( isset($array['position']) )
      $instance->setPosition($array['position']);

    if( isset($array['id']) )
      $instance->setId($array['id']);

    if( isset($array['notice']) )
      $instance->setNotice($array['notice']);

    return $instance;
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

    return $this->label;
  }

  public function setLabel($label)
  {
    return $this->label = $label;
  }

  public function getUrl()
  {
    return $this->url;
  }

  public function getNormalUrl()
  {
    return CHtml::normalizeUrl($this->getUrl());
  }

  public function setUrl($url)
  {
    $this->url = $url;
  }

  /**
   * @return mixed
   */
  public function getPosition()
  {
    return $this->position;
  }

  /**
   * @param mixed $position
   */
  public function setPosition($position)
  {
    $this->position = $position;
  }

  /**
   * @return array
   */
  public function getItems()
  {
    if( !is_null($this->itemsList) )
      return $this->itemsList->getList();

    return $this->items;
  }

  /**
   * @param array $items
   */
  public function setItems($items)
  {
    $this->items = $items;
  }

  /**
   * @param array $items
   */
  public function addItem($item)
  {
    $this->items[$item->id] = $item;
  }

  public function createItemsList($item)
  {
    $this->itemsList = new MenuElementList($item);
  }

  public function getCssClass()
  {
    return $this->getProperty('css');
  }

  public function getSysname()
  {
    return $this->getProperty('sysname');
  }

  /**
   * @return bool
   */
  public function isActive()
  {
    foreach(Yii::app()->controller->activeUrl as $activeUrl)
    {
      if( $activeUrl == $this->getUrl() )
        return $activeUrl == $this->getUrl();
    }

    return false;
  }
}