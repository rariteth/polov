<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class SitemapMenu
 * @method static SitemapMenu model(string $class = __CLASS__)
 * @property integer $id
 * @property string $name
 * @property integer $position
 * @property SitemapMenuItem[] $sitemapMenuItem
 */
class SitemapMenu extends SActiveRecord
{
  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    
    return array(
      'condition' => $alias.'.visible=1',
      'order' => 'IF(position=0, 1, 0), position ASC'
    );
  }
  
  public function relations()
  {
    return [
      'sitemapMenuItem' => [self::HAS_MANY, 'SitemapMenuItem', 'parent']
    ];
  }
  
  /**
   * @return MenuElement[]
   */
  public function getItems()
  {
    $menu = [];
    
    foreach($this->sitemapMenuItem as $item)
    {
      $menuEl = [
        'label' => $item->name,
        'position' => $item->position,
        'url' => $item->url,
      ];
      
      $menu[] = MenuElement::createFromArray($menuEl);
    }
    
    return $menu;
  }
  
}