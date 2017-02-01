<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuBuilder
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
  private $cacheExpire = 300;

  private $imagePath = '/f/product/';

  public function __construct()
  {
    $this->assignment = ProductAssignment::model();
  }

  /**
   * @param $sysname
   *
   * @return array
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
   * @param integer $partitionId
   * @param bool $withSectionMenu
   *
   * @return array
   */
  public function getPartitionsMenu($partitionId = null, $withSectionMenu = false)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['partition_id']) && !isset($menu[$item['partition_id']]) )
        $menu[$item['partition_id']] = $this->buildPartitionItem($item);

      if( $withSectionMenu )
      {
        if( !empty($item['section_id']) && !isset($menu[$item['partition_id']]['items'][$item['section_id']]) )
          $menu[$item['partition_id']]['items'][$item['section_id']] = $this->buildSectionItem($item);

        $menu[$item['partition_id']]['itemOptions']['class'] = 'with-dropdown';
      }
    }

    $this->sortRecursive($menu);

    if( $partitionId )
    {
      $menu = CMap::mergeArray($menu, array(
        999 => array(
          'label' => 'Покупателям',
          'itemOptions' => array('class' => 'with-dropdown'),
          'items' => $this->getMenu('top-'.$partitionId)
        ),
      ));
    }

    $this->setCache($key, $menu);

    return $menu;
  }

  /**
   * @param $partitionId
   *
   * @return array
   */
  public function getPartitionMenu($partitionId)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    // $menu = $this->getSectionTypeByPartitionMenu($partitionId, array(ProductSection::BIKES_ID), '<span class="menu-icon frames-{typeFrame}"><img src="{icon}"></span><span>{label}</span>');
    $menu = $this->getSectionTypeByPartitionMenu($partitionId, array(ProductSection::BIKES_ID), '<span>{label}</span>');
    $menu = CMap::mergeArray($menu, $this->getMenu('partition-'.$partitionId.'-menu'));

    foreach($menu as $i => $item)
    {
      if( !empty($item['items']) )
        $menu[$i]['itemOptions']['class'] = 'with-dropdown';
    }

    $menu = CMap::mergeArray($menu, array(
      997 => array(
        'label' => 'Покупателям',
        'itemOptions' => array('class' => 'only-mobile with-dropdown'),
        'items' => $this->getMenu('top-'.$partitionId)
      ),
      998 => array(
        'label' => Yii::app()->user->isGuest ? 'Авторизация' : 'Личный кабинет',
        'itemOptions' => array('class' => 'only-mobile'),
        'url' => Yii::app()->user->isGuest ? array('user/login') : array('user/orders/history'),
      ),
      999 => array(
        'label' => 'Сравнение',
        'itemOptions' => array('class' => 'only-small-mobile compare-link'),
        'url' => array('compare/index'),
      ),
      1000 => array(
        'label' => 'Избранное',
        'itemOptions' => array('class' => 'only-small-mobile fav-link'),
        'url' => array('favorite/index'),
      )
    ));

    $this->setCache($key, $menu);

    return $menu;
  }

  protected function getSectionTypeByPartitionMenu($partitionId, array $filterTypesBySections = null, $labelTemplate = '{label}')
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionId);

    $menu = array();
    $assignments = $this->getAssignments($criteria);

    foreach($assignments as $item)
    {
      if( !empty($item['section_id']) && !isset($menu[$item['section_id']]) )
      {
        $menu[$item['section_id']] = $this->buildSectionItem($item);
      }

      if( !is_null($filterTypesBySections) && !in_array($item['section_id'], $filterTypesBySections) )
        continue;

      if( !empty($item['type_id']) && !isset($menu[$item['section_id']]['items'][$item['type_id']]) )
      {
        $menuItem = $this->buildTypeItem($item);
        $menuItem['label'] = ViewHelper::replace($labelTemplate, [
          'typeFrame' => $menuItem['type_frame'],
          'icon' => $menuItem['icon'],
          'label' => $menuItem['label'],
        ]);
        $menu[$item['section_id']]['items'][$item['type_id']] = $menuItem;
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  /**
   * @return array
   */
  public function getSectionMenu()
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['section_id']) && !isset($menu[$item['section_id']]) )
        $menu[$item['section_id']] = $this->buildSectionItem($item);
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  /**
   * @param $item
   *
   * @return array
   */
  public function getSectionTypeMenu()
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['section_id']) && !isset($menu[$item['section_id']]) )
      {
        $menu[$item['section_id']] = $this->buildSectionItem($item);
      }

      if( !empty($item['type_id']) && !isset($menu[$item['section_id']]['items'][$item['type_id']]) )
      {
        $menu[$item['section_id']]['items'][$item['type_id']] = $this->buildTypeItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  public function getTypeMenu($sectionId)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();
    $assignments = $this->getAssignments();

    $daoProduct = new DaoProduct();

    foreach($assignments as $item)
    {
      if( $item['section_id'] != $sectionId )
        continue;

      if( !empty($item['type_id']) && !isset($menu[$item['type_id']]) )
      {
        $menu[$item['type_id']] = $this->buildTypeItem($item);
        $menu[$item['type_id']]['normalizedUrl'] = CHtml::normalizeUrl($menu[$item['type_id']]['url']);
        $menu[$item['type_id']]['ajaxUrl'] = Yii::app()->controller->createUrl('product/typePopup', array('typeId' => $item['type_id']));

        $criteria = new CDbCriteria();
        $criteria->distinct = true;
        $criteria->compare('a.type_id', $item['type_id']);
        $criteria->compare('a.visible', 1);
        $criteria->compare('t.visible', 1);
        $criteria->compare('t.dump', 1);
        $menu[$item['type_id']]['productsAmount'] = $daoProduct->countProducts($criteria);
      }

      if( !empty($item['collection_id']) && !isset($menu[$item['type_id']]['items'][$item['collection_id']]) )
      {
        $menu[$item['type_id']]['items'][$item['collection_id']] = $this->buildCollectionItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  public function getTypeSubMenu($typeId)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();

    Yii::import('backend.modules.product.models.ProductTypeMenu');
    $productTypeMenu = ProductTypeMenu::model()->findAllByAttributes(['type_id' => $typeId]);

    foreach($productTypeMenu as $item)
    {
      $menu[] = [
        'label' => $item['name'],
        'url' => $item['url'],
        'normalizedUrl' => $item['url'],
        'position' => $item['position']
      ];
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  public function getCollectionMenu($typeId)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( $item['type_id'] != $typeId )
        continue;

      if( !empty($item['collection_id']) && !isset($menu[$item['collection_id']]) )
      {
        $menu[$item['collection_id']] = $this->buildCollectionItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  public function getCategorySectionTypeByPartitionMenu($partitionId, $allowedCategoryList = [])
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionId);

    if( !empty($allowedCategoryList) )
      $allowedCategoryList = Arr::createWithSameKeys($allowedCategoryList);

    $menu = array();
    $assignments = $this->getAssignments($criteria);

    foreach($assignments as $item)
    {
      if( empty($item['category_id']) || empty($item['section_id']) )
        continue;

      if( !empty($allowedCategoryList) && !isset($allowedCategoryList[$item['category_id']]) )
        continue;

      if( !isset($menu[$item['category_id']]) )
      {
        $menu[$item['category_id']] = $this->buildCategoryItem($item);
      }

      if( !isset($menu[$item['category_id']]['items'][$item['section_id']]) )
      {
        $menu[$item['category_id']]['items'][$item['section_id']] = $this->buildCategorySectionItem($item);
      }

      if( !empty($item['type_id']) && !isset($menu[$item['category_id']]['items'][$item['section_id']]['items'][$item['type_id']]) )
      {
        $menu[$item['category_id']]['items'][$item['section_id']]['items'][$item['type_id']] = $this->buildCategoryTypeItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  public function getCategoryTypeMenu($partitionId, $categoryId)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( $item['partition_id'] != $partitionId )
        continue;

      if( $item['category_id'] != $categoryId )
        continue;

      if( !isset($menu[$item['type_id']]) )
      {
        $menu[$item['type_id']] = $this->buildCategoryTypeItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($key, $menu);

    return $menu;
  }

  public function createTagMenu(&$productIcons, $partition, $selectionTags)
  {
    $menu = $this->createFirstPartMenu($productIcons, $partition);

    foreach($selectionTags as $tag)
    {
      $menu[$tag->name] = Yii::app()->controller->createUrl('product/tag', ['url' => $tag->url]);
    }

    return $menu;
  }

  private function createFirstPartMenu(&$productIcons, ProductPartition $partition)
  {
    $key = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($key) )
      return $this->getCache($key);

    $iconsIdList = [
      'hit-prodazh',
      'novinka',
      'rasprodazha'
    ];

    $baseCriteria = new CDbCriteria();
    $baseCriteria->distinct = true;
    $baseCriteria->compare('a.partition_id', $partition->id);

    $menu = [];
    foreach($iconsIdList as $iconId)
    {
      $criteria = clone $baseCriteria;
      $criteria->compare('product.'.$productIcons[$iconId]['condition'], 1);

      // to-do: не оптимальный код, при оптимизации обратить внимание
      if( $this->getAssignments($criteria) )
        $menu[$productIcons[$iconId]['label']] = Yii::app()->controller->createUrl('product/icon', ['partition' => $partition->url, 'icon' => $iconId]);
    }

    $this->setCache($key, $menu);

    return $menu;
  }

  private function buildPartitionItem($item)
  {
    return array(
      'label' => $item['partition_name'],
      'position' => $item['partition_position'],
      'url' => array('product/partition', 'partition' => $item['partition_url']),
      'itemOptions' => array('class' => 'icon-'.$item['partition_id']),
      'items' => array(),
    );
  }

  private function buildSectionItem($item)
  {
    return array(
      'label' => $item['section_name'],
      'position' => $item['section_position'],
      'url' => array('product/section', 'partition' => $item['partition_url'], 'section' => $item['section_url']),
      'items' => array(),
    );
  }

  private function buildCategoryItem($item)
  {
    return array(
      'label' => $item['category_name'],
      'url' => array('product/category', 'partition' => $item['partition_url'], 'category' => $item['category_url']),
      'items' => array(),
    );
  }

  private function buildCategorySectionItem($item)
  {
    return array(
      'label' => $item['section_name'],
      'position' => $item['section_position'],
      'url' => array('product/sectionCategory', 'partition' => $item['partition_url'], 'category' => $item['category_url'], 'section' => $item['section_url']),
      'items' => array(),
    );
  }

  private function buildCategoryTypeItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/typeCategory', 'partition' => $item['partition_url'], 'category' => $item['category_url'], 'type' => $item['type_url']),
      'icon' => $this->buildImage($item['type_icon']),
      'items' => array(),
    );
  }

  private function buildTypeItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/type', 'partition' => $item['partition_url'], 'type' => $item['type_url']),
      'img' => $this->buildImage($item['type_img']),
      'icon' => $this->buildImage($item['type_icon']),
      'type_frame' => $item['type_frame']
    );
  }

  private function buildCollectionItem($item)
  {
    return array(
      'label' => $item['collection_name'],
      'position' => $item['collection_position'],
      'url' => array('product/collection', 'partition' => $item['partition_url'], 'collection' => $item['collection_url']),
    );
  }

  private function buildImage($image, $default = '/i/sp.gif')
  {
    return !empty($image) ? $this->imagePath.$image : $default;
  }

  private function sortRecursive(&$menu)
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

  private function getKey($method, $args)
  {
    return $method.crc32(serialize($args));
  }

  /**
   * @param string $key
   *
   * @return bool
   */
  private function cacheExists($key)
  {
    return Yii::app()->cache->offsetExists($this->cachePrefix.$key);
  }

  /**
   * @param $key
   *
   * @return mixed
   */
  private function getCache($key)
  {
    return Yii::app()->cache->offsetGet($this->cachePrefix.$key);
  }

  /**
   * @param string $key
   * @param mixed $data
   */
  private function setCache($key, $data)
  {
    Yii::app()->cache->set($this->cachePrefix.$key, $data, $this->cacheExpire);
  }

  private function getAssignments(CDbCriteria $criteria = null)
  {
    $criteria = is_null($criteria) ? new CDbCriteria() : $criteria;
    $criteria->compare('product.dump', 1);

    return $this->assignment->getAssignments($criteria);
  }
}
