<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 *
 */
class MenuBuilder extends BaseMenuBuilder
{
  protected $structure = [
    'partition',
    'section',
    'type',
    'collection',
    'category'
  ];

  public function getTopMenu($dropdown = [])
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getMenu('top', 2);

    if (!empty($dropdown))
    {
        array_walk_recursive($menu, function (&$element, $key) use ($dropdown)
        {
            if (count($element['items']) > 0)
            {
                // itemOptions
                $options = Arr::get($element, 'itemOptions', [], true);
                $class = Arr::get($options, 'class', '', true);

                $options['class'] = $class . ' ' . Arr::get($dropdown, 'itemClass', '', true);
                $element->itemOptions = $options;

                // submenuOptions
                $options = Arr::get($element, 'submenuOptions', [], true);
                $class = Arr::get($options, 'class', '', true);

                $options['class'] = $class . ' ' . Arr::get($dropdown, 'wrapperClass', '', true);
                $element->submenuOptions = $options;

                // submenuTemplate
                $element->submenuTemplate = '<div class="dropdown">{submenu}</div>';
            }

        });
    }

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @return IMenuElement[]
   */
  public function getCatalogMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( empty($item['partition_id']) )
        continue;

      if( !isset($menu[$item['partition_id']]) )
      {
        $menu[$item['partition_id']] = $this->buildPartitionItem($item);
      }

      if( empty($item['section_id']) )
        continue;

      if( !isset($menu[$item['partition_id']]['items'][$item['section_id']]) )
      {
        $menu[$item['partition_id']]['items'][$item['section_id']] = $this->buildSectionItem($item);
      }

/*      if( empty($item['type_id']) )
        continue;

      if( !isset($menu[$item['partition_id']]['items'][$item['section_id']]['items'][$item['type_id']]) )
      {
        $menu[$item['partition_id']]['items'][$item['section_id']]['items'][$item['type_id']] = $this->buildTypeItem($item);
        $menu[$item['partition_id']]['level3'] = true;
      }*/
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getPartitionMenuByCategory($categoryId)
  {
    $menuData = array_filter($this->getAssignments(['section', 'category']), function ($item) use($categoryId){
      return isset($item['category_id']) && $categoryId == $item['category_id'];
    });
    
    $menu = array_map(function ($item) {
      
      $data = $this->buildSectionItem($item);
      $data['url'] = Yii::app()->filter->request->getFilterUrl(['category_id' => $item['category_id']], CHtml::normalizeUrl($data['url']));
      return $data;
    }, $menuData);

    $this->sortRecursive($menu);

    return $menu;
  }
  
  public function getCatalogMobileMenu()
  {
    $menu = $this->getMenu('catalog-mobil');
    $mergeLineExtendData = $this->getMenu('catalog');
  
    foreach($mergeLineExtendData as $key => $extMenu)
      if($extMenu->getLabel() == 'Каталог')
      {
        unset($mergeLineExtendData[$key]);
      }
  
    $menu = ViewHelper::mergeMenu($menu, $mergeLineExtendData);
    
    $this->sortRecursive($menu);
    
    return $menu;
  }
  
  
  public function getCatalogExtendedMenu()
  {
    $catalogMenu = $this->getCatalogMenu();
    $extendedData = $this->getMenu('catalog-merge');

    foreach($extendedData as $item)
    {
      if( preg_match("/partition(\d+)/", $item->getSysname(), $matches) )
      {
        if($findIndex = $this->findPartition($matches[1], $catalogMenu))
        {
          foreach($item['items'] as $subitem)
            $catalogMenu[$findIndex]['items']['merged'.count($catalogMenu[$findIndex]['items'])] = $subitem;
        }
      }
      else if( $parentIndex = $this->findParentIndex($item->getSysname(), $catalogMenu) )
      {
        if( empty($item['items']) )
          continue;

        $catalogMenu[$parentIndex]['items'][$item->getSysname()]['items'] = $item['items'];
/*        $subMenu = [];
        foreach($item['items'] as $item)
        {
          //if( $item->getSysname() == 'column' )
            $catalogMenu[$parentIndex][$item->getSysname()]['items'] = [];
        }*/
      }

    }


    $this->sortRecursive($catalogMenu);
    $mergeLineExtendData = $this->getMenu('catalog');
    
    foreach($mergeLineExtendData as $key => $extMenu)
      if($extMenu->getLabel() == 'Каталог')
      {
        unset($mergeLineExtendData[$key]);
      }
    
    return ViewHelper::mergeMenu($catalogMenu, $mergeLineExtendData);
  }


  protected function findPartition($index, $menu)
  {
    foreach($menu as $level1Id => $level1)
    {
      if($level1Id==$index)
        return $level1Id;
    }
    return null;
  }

  protected function findParentIndex($index, $menu)
  {
    foreach($menu as $level1Id => $level1)
    {
      if( empty($level1['items']) )
        continue;

      foreach($level1['items'] as $level2Id => $level2)
      {
        if($level2Id == $index)
          return $level1Id;
      }
    }
    return null;
  }

  /**
   * @return IMenuElement[]
   */
  public function getSectionMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( empty($item['section_id']) )
        continue;

      if( !isset($menu[$item['section_id']]) )
      {
        $menu[$item['section_id']] = $this->buildSectionItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getPartitionMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( empty($item['partition_id']) )
        continue;

      if( !isset($menu[$item['partition_id']]) )
      {
        $menu[$item['partition_id']] = $this->buildPartitionItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getTypeTagMenu(ProductType $type)
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = [];

    $tags = $type->getTagGroupedByType();

    $typeTags = Arr::get($tags, $type->id, []);
    foreach($typeTags as $tag)
    {
      $menu[$tag['id']] = [
        'label' => $tag['name'],
        'url' => ['product/tag', 'url' => $tag['url']]
      ];
    }


    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCategoryTypeMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['category_id']) && !isset($menu[$item['category_id']]) )
      {
        $menu[$item['category_id']] = $this->buildCategoryItem($item);
      }

      if( !empty($item['category_id']) && !empty($item['type_id']) && !isset($menu[$item['category_id']]['items'][$item['type_id']]) )
      {
        $menu[$item['category_id']]['items'][$item['type_id']] = $this->buildTypeCategoryItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @param $item
   *
   * @return IMenuElement
   */
  private function buildPartitionItem($item)
  {
/*    return MenuElement::createFromArray([
      'label' => $item['partition_name'],
      'position' => $item['partition_position'],
      'url' => ['product/partition', 'partition' => $item['partition_url']]
    ]);*/

    return [
      'label' => $item['partition_name'],
      'position' => $item['partition_position'],
      'url' => ['product/partition', 'partition' => $item['partition_url']]
    ];
  }

  private function buildSectionItem($item)
  {
    return array(
      'label' => $item['section_name'],
      'position' => $item['section_position'],
      'url' => array('product/section', 'section' => $item['section_url']),
      'section_id' => $item['section_id'],
      'image' => $this->buildImage($item['section_img']),
      'items' => array(),
    );
  }

  private function buildTypeItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/type', 'type' => $item['type_url']),
    );
  }

  private function buildCategoryItem($item)
  {
    return array(
      'label' => $item['category_name'],
      'position' => $item['category_position'],
      'url' => array('product/category', 'category' => $item['category_url']),
      'items' => array(),
    );
  }

  private function buildTypeCategoryItem($item)
  {
    return array(
      'label' => $item['type_name'],
      'position' => $item['type_position'],
      'url' => array('product/typeCategory', 'type' => $item['type_url'], 'category' => $item['category_url'])
    );
  }
}
