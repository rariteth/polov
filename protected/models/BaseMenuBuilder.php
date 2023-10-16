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
  protected $structure = [
    'section',
    'category'
  ];
  
  /**
   * @var DaoAssignment
   */
  private $daoAassignment;
  
  /**
   * @var string
   */
  private $cachePrefix = 'menuBuilder';
  
  /**
   * @var integer
   */
  private $cacheExpire = 950;
  
  private $imagePath = '/f/product/';
  
  protected $currentUrlMenu;
  
  public function __construct()
  {
    $this->daoAassignment = new DaoAssignment();
  }
  
  /**
   * @param $sysname
   *
   * @return MenuElement[]
   */
  public function getMenu($sysname, $depth = null)
  {
    $key = __METHOD__.$sysname;
    
    if( $this->cacheExists($key) )
      return $this->getCache($key);
    
    $menu = Menu::model()->getMenu($sysname, $depth);
    
    $this->setCache($key, $menu);
    
    return $menu;
  }
  
  /**
   * @return MenuElement[]
   */
  public function getMenuFromCurrentUrl()
  {
    
    if( is_null($this->currentUrlMenu) )
    {
      if( Yii::app()->request instanceof FilterHttpRequest )
        $url = Yii::app()->request->getCurrentFilterUrl();
      else
        $url = Yii::app()->controller->getCurrentUrl();
      
      $menu = [];
      
      $criteria = new CDbCriteria();
      $criteria->compare('visible', 1);
      $criteria->order = 'regular_expression ASC';
      
      $urlMenuList = UrlMenu::model()->findAll($criteria);
      foreach($urlMenuList as $urlMenu)
      {
        if( Utils::urlCompare($url, $urlMenu->pattern, $urlMenu->regular_expression) )
        {
          $menu = array_merge($menu, $urlMenu->createMenu());
          //break;
        }
      }
      
      uasort($menu, SortingHelper::sortByPosition());
      
      $this->currentUrlMenu = $menu;
    }
    
    return $this->currentUrlMenu;
  }
  
  public function getTopMenuFromCurrentUrl()
  {
    return array_filter($this->getMenuFromCurrentUrl(), function ($item) {
      return in_array($item->getProperty('location'), [UrlMenu::LOCATION_TOP, UrlMenu::LOCATION_TOP_BOTTOM]);
    });
  }
  
  public function getBottomMenuFromCurrentUrl()
  {
    return array_filter($this->getMenuFromCurrentUrl(), function ($item) {
      return in_array($item->getProperty('location'), [UrlMenu::LOCATION_BOTTOM, UrlMenu::LOCATION_TOP_BOTTOM]);
    });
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
    
    uasort($menu, function ($a, $b) {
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
  
  protected function getAssignments($structure = null)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);
    
    if( is_null($structure) )
      $structure = $this->structure;
    
    $criteria = new CDbCriteria();
    $criteria->join .= ' JOIN {{product}} as p on(p.id = t.product_id)';
    $criteria->compare('p.visible', 1);
    $criteria->compare('p.archive', 0);
    
    $assignments = $this->daoAassignment->getAssignmentByStructure($structure, $criteria);
    
    $this->setCache($key, $assignments);
    
    return $assignments;
  }
}