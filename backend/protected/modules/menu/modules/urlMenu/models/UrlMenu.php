<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('backend.modules.menu.modules.urlMenu.models.UrlMenuItem');
Yii::import('backend.modules.menu.modules.urlMenu.components.UrlMenuItemElement');
Yii::import('frontend.models.menu.facade.MenuElement');
/**
 * Class UrlMenu
 *
 * @method static UrlMenu model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $pattern
 * @property string $name
 * @property integer $regular_expression
 * @property integer $position
 * @property UrlMenuItem[] $items
 */
class UrlMenu extends SActiveRecord
{
  public function relations()
  {
    return [
      'items' => [self::HAS_MANY, 'UrlMenuItem', 'parent']
    ];
  }

  public function createMenu()
  {
    $menu = [];

    foreach($this->items as $item)
    {
      $menu[] = MenuElement::createByMenuItem($item);
    }

    return $menu;
  }
}