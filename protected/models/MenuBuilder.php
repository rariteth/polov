<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Для меню каталога в бэкенде можно создать меню с такими системными именами, тогда будет тянуться оттуда:
 * - catalog_room - для блока Помещения
 * - catalog_color - для блока Цвета
 * - catalog_picture - для блока Рисунки
 * - catalog_price - для блока Цена
 * - catalog_vid - для блока Вид
 * - catalog_brands - для блока Популярные бренды
 */
class MenuBuilder extends BaseMenuBuilder
{
  public function getTopMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    //$menu = $this->getPartitionSectionTypeMenu();

    $menu = [];

    foreach($menu as $key => $item)
    {
      if( empty($item['items']) )
        continue;

      $menu[$key]['itemOptions']['class']= 'has-dropdown';

      foreach($item['items'] as $keySubmenu => $itemSubmenu)
      {
        if( empty($itemSubmenu['items']) )
          continue;

        $menu[$key]['items'][$keySubmenu]['itemOptions']['class']= 'has-dropdown js-first-level-anchor';
        $menu[$key]['items'][$keySubmenu]['submenuOptions']['class'] = 'dropdown dropdown_second-level';
      }
    }

    /*$menu[] = [
      'label' => 'Скидки',
      'url' => '#'
    ];*/

    $menu[] = [
      'label' => 'Бренды',
      'url' => ['product/categories']
    ];

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @return IMenuElement[]
   */
  public function getPartitionMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = array();
    $assignments = $this->getAssignments();

    foreach($assignments as $item)
    {
      if( !empty($item['partition_id']) && !isset($menu[$item['partition_id']]) )
      {
        $menu[$item['partition_id']] = $this->buildPartitionItem($item);
      }
    }

    $this->sortRecursive($menu);
    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getSectionMenuByPartitionId($partitionId)
  {
    if( $menu = Arr::get($this->getPartitionSectionTypeMenu(), $partitionId) )
      return $menu['items'];

    return [];
  }

  public function getTypeMenuByPartitionSectionId($partitionId, $sectionId)
  {
    $menu = $this->getPartitionSectionTypeMenu();

    if( isset($menu[$partitionId]) && isset($menu[$partitionId]['items'][$sectionId]) )
      return $menu[$partitionId]['items'][$sectionId]['items'];

    return [];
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
    return MenuElement::createFromArray([
      'label' => $item['partition_name'],
      'position' => $item['partition_position'],
      'url' => ['product/partition', 'partition' => $item['partition_url']]
    ]);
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

  public function getCatalogRoomMenu()
  {
    $menu = $this->getMenu('catalog_room');
    if (!empty($menu))
      return $menu;

    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getParameterMenu('room', ['limit' => 10, 'order' => 't.name',], function ($item)
    {
      return '#';
    });

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogColorMenu()
  {
    $menu = $this->getMenu('catalog_color');
    if (!empty($menu))
      return $menu;

    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = [];

    $criteria = (new CDbCriteria());
    $criteria->with = array(
      'parameterName' => array(
        'select' => false,
        'alias' => 'pn',
      ),
    );
    $criteria->compare('pn.key', 'color');

    $rows = ProductParameterVariant::model()->findAll($criteria);
    foreach ($rows as $item)
    {
      /**
       * @var ProductParameterVariant $item
       */
      $menu[$item->id] = [
        'label' => '',
        'position' => $item->position,
        'url' => '#', //array('product/type', 'type' => $item['type_url']),
        'itemOptions' => ['class' => 'item',],
        'linkOptions' => ['style' => 'background-color:' . $item->notice . ';', 'title' => CHtml::encode($item->name),],
      ];
    }

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogPriceMenu()
  {
    return $this->getMenu('catalog_price');
  }

  public function getCatalogPictureMenu()
  {
    $menu = $this->getMenu('catalog_picture');
    if (!empty($menu))
      return $menu;

    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getParameterMenu('picture', ['limit' => 10,], function ($item)
    {
      return '#';
    });

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogVidMenu()
  {
    $menu = $this->getMenu('catalog_vid');
    if (!empty($menu))
      return $menu;

    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getParameterMenu('vid', ['order' => 't.name ASC'], function ($item)
    {
      return '#';
    });

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogBrandsMenu()
  {
    $menu = $this->getMenu('catalog_brands');
    if (!empty($menu))
      return $menu;

    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = [];

    $rows = ProductCategory::model()->popular()->findAll();
    foreach ($rows as $item)
    {
      /**
       * @var ProductCategory $item
       */
      $menu[$item->id] = [
        'label' => $item->name,
        'position' => $item->position,
        'url' => array('product/category', 'category' => $item->url),
      ];
    }

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  /**
   * @param string $key
   * @param CDbCriteria|array|null $criteria
   * @param callable|null $urlCallback
   * @return array
   */
  private function getParameterMenu($key, $criteria = null, callable $urlCallback = null)
  {
    $menu = [];

    $criteria = $criteria instanceof CDbCriteria ? $criteria : (is_array($criteria) ? new CDbCriteria($criteria) : new CDbCriteria());
    $criteria->with = array(
      'parameterName' => array(
        'select' => false,
        'alias' => 'pn',
      ),
    );
    $criteria->compare('pn.key', $key);

    $rows = ProductParameterVariant::model()->findAll($criteria);
    foreach ($rows as $item)
    {
      /**
       * @var ProductParameterVariant $item
       */
      $menu[$item->id] = [
        'label' => $item->name,
        'position' => $item->position,
        'url' => (is_callable($urlCallback)) ? $urlCallback($item) : '#',
      ];
    }

    return $menu;
  }
}
