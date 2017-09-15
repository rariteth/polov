<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.menu.facade.MenuElement');
Yii::import('backend.modules.menu.modules.urlMenu.models.UrlMenu');

class BaseMenuBuilder
{
  /**
   * @var ProductAssignment
   */
  private $assignment;

  /**
   * @var string
   */
  private $cachePrefix = 'menuBuilder';

  /**
   * @var integer
   */
  private $cacheExpire = 950;

  private $imagePath = '/f/product/';

  public function __construct()
  {
    $this->assignment = ProductAssignment::model();
  }

  /**
   * @param $sysname
   *
   * @return MenuElement[]
   */
  public function getMenu($sysname)
  {
    $key = __METHOD__.$sysname;

    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = Menu::model()->getMenu($sysname);

    $this->setCache($key, $menu);

    return $menu;
  }

  /**
   * @return MenuElement[]
   */
  public function getMenuFromCurrentUrl()
  {
    if( Yii::app()->request instanceof FilterHttpRequest )
      $url = Yii::app()->request->getCurrentFilterUrl();
    else
      $url = Yii::app()->controller->getCurrentUrl();

    $key = __METHOD__.$url;

    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = [];

    $urlMenuList = UrlMenu::model()->findAllByAttributes(['visible' => 1]);
    foreach($urlMenuList as $urlMenu)
    {
      if( Utils::urlCompare($url, $urlMenu->pattern, $urlMenu->regular_expression) )
      {
        $menu = $urlMenu->createMenu();
      }
    }
    $this->setCache($key, $menu);

    return $menu;
  }

  protected function buildImage($image, $default = '/i/sp.gif')
  {
    return !empty($image) ? $this->imagePath.$image : $default;
  }

  protected function sortRecursive(&$menu)
  {
    foreach($menu as $key => $element)
    {
      if( !empty($menu[$key]['items']) )
        $this->sortRecursive($menu[$key]['items']);
    }

    uasort($menu, function ($a, $b)
    {
      if( isset($a['position']) )
      {
        if( $a['position'] == 0 )
          $a['position'] = 999999;

        if( $b['position'] == 0 )
          $b['position'] = 999999;

        if( $a['position'] > $b['position'] )
          return 1;
        else if( $a['position'] < $b['position'] )
          return -1;
        else
          return strcmp($a['label'], $b['label']);
      }

      return strcmp($a['label'], $b['label']);
    });
  }

  protected function getKey($method, $args)
  {
    return $method.crc32(serialize($args));
  }

  /**
   * @param string $key
   *
   * @return bool
   */
  protected function cacheExists($key)
  {
    return Yii::app()->cache->offsetExists($this->cachePrefix.$key);
  }

  /**
   * @param $key
   *
   * @return mixed
   */
  protected function getCache($key)
  {
    return Yii::app()->cache->offsetGet($this->cachePrefix.$key);
  }

  /**
   * @param string $key
   * @param mixed $data
   */
  protected function setCache($key, $data)
  {
    Yii::app()->cache->set($this->cachePrefix.$key, $data, $this->cacheExpire, Utils::getDependency());
  }

  protected function getAssignments(CDbCriteria $criteria = null)
  {
    $criteria = is_null($criteria) ? new CDbCriteria() : $criteria;

    return $this->assignment->getAssignments($criteria);
  }
}