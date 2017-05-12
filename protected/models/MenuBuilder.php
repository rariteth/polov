<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuBuilder extends BaseMenuBuilder
{
  public function getTopMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getSectionTypeMenu();

    $menu[ProductSection::WINE_ID] = array_merge(
      $menu[ProductSection::WINE_ID], [
        'itemOptions' => ['class' => 'has-dropdown'],
        'template' => '{menu} '.WineHelper::getVineSubmenu(
          $menu[ProductSection::WINE_ID]['items'],
          $this->getMenu('wine_price'),
          $this->getMenu('wine_sugar'),
          $this->getMenu('wine_events')
        )
      ]
    );

    // Пока скрывае типы
    foreach($menu as $key => $item)
    {
        $menu[$key]['items'] = [];
    }

    //$menu[] = ['itemOptions' => ['class' => 'menu-all'], 'label' => 'Все товары', 'mobileClass' => 'bb'];
    //$menu[] = ['itemOptions' => ['class' => 'menu-discount'], 'label' => 'Со скидкой', 'mobileClass' => 'bb'];

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @return array
   */
  public function getSectionMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['section_id']) && !isset($menu[$item['section_id']]) )
      {
        $menu[$item['section_id']] = $this->buildSectionItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @return array
   */
  public function getSectionTypeMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getTypeMenu($sectionId)
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getTypeSubMenu($typeId)
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = array();

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCollectionMenu($typeId)
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCategorySectionTypeByPartitionMenu($partitionId, $allowedCategoryList = [])
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCategoryTypeMenu($partitionId, $categoryId)
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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
    $this->setCache($cacheKey, $menu);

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
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  private function buildSectionItem($item)
  {
    return array(
      'label' => $item['section_name'],
      'position' => $item['section_position'],
      'url' => array('product/section', 'section' => $item['section_url']),
      'items' => array(),
    );
  }

  private function buildCategoryItem($item)
  {
    return array(
      'label' => $item['category_name'],
      'url' => array('product/category', 'category' => $item['category_url']),
      'items' => array(),
    );
  }

  private function buildCategorySectionItem($item)
  {
    return array(
      'label' => $item['section_name'],
      'position' => $item['section_position'],
      'url' => array('product/sectionCategory', 'category' => $item['category_url'], 'section' => $item['section_url']),
      'items' => array(),
    );
  }

  private function buildCategoryTypeItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/typeCategory', 'category' => $item['category_url'], 'type' => $item['type_url']),
      'icon' => $this->buildImage($item['type_icon']),
      'items' => array(),
    );
  }

  private function buildTypeItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/type', 'type' => $item['type_url']),
      'img' => $this->buildImage($item['type_img']),
      'icon' => $this->buildImage($item['type_icon']),
      'type_frame' => $item['type_frame']
    );
  }

}
