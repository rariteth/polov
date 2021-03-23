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
 * @property string $location
 * @property UrlMenuItem[] $urlMenuItem
 */
class UrlMenu extends SActiveRecord
{

  const LOCATION_TOP = 'top';

  const LOCATION_BOTTOM = 'bottom';

  const LOCATION_TOP_BOTTOM = 'top/bottom';

  public static $location = [
    self::LOCATION_TOP => 'Верх',
    self::LOCATION_BOTTOM => 'Низ',
    self::LOCATION_TOP_BOTTOM => 'Верх и низ'
  ];

  public function relations()
  {
    return [
      'urlMenuItem' => [self::HAS_MANY, 'UrlMenuItem', 'parent']
    ];
  }

  /**
   * @return MenuElement[]
   */
  public function createMenu()
  {
    $menu = [];

    foreach($this->urlMenuItem as $item)
    {
      $menuElement = MenuElement::createByMenuItem($item);
      $menuElement->setPropertyValue('location', $this->location);
      $menu[] = $menuElement;
    }

    return $menu;
  }
}