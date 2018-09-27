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
 * - catalog_brands - для блока Популярные бренды/фабрики
 */
class MenuBuilder extends BaseMenuBuilder
{
  protected $structure = [
    'partition',
    'country',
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
  public function getPartitionMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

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
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getMenu('catalog_room');
    if (!empty($menu))
    {
      $this->setCache($cacheKey, $menu);

      return $menu;
    }

    $menu = $this->getParameterMenu('room', ['limit' => 10, 'order' => 't.name',]);

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogColorMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getMenu('catalog_color');
    if (!empty($menu))
    {
      $this->setCache($cacheKey, $menu);

      return $menu;
    }

    $menu = [];

    $criteria = new CDbCriteria();
    $criteria->with = array(
      'parameterName' => array(
        'select' => false,
        'alias' => 'pn',
      ),
    );
    $criteria->compare('pn.key', 'color');

    /** @var FilterHttpRequest $request */
    $routeUrl = Yii::app()->createUrl('product/partition', ['partition' => ProductPartition::findUrlById(ProductPartition::OBOI_ID)]);
    $request = Yii::app()->request;

    $rows = ProductParameterVariant::model()->findAll($criteria);
    foreach ($rows as $item)
    {
        if (!isset($ppnAllias))
        {
            $df = new DaoFacet();
            $data = $df->getParameterByAttributes(['parameter' => $item->param_id]);
            $ppnAllias = Arr::get($data, 'alias', 'color', true);
        }

      /**
       * @var ProductParameterVariant $item
       */
      $menu[$item->id] = [
        'label' => '',
        'position' => $item->position,
        'url' => $request->getFilterUrl([$ppnAllias => $item->facetAlias], $routeUrl), // '/oboi/f/' . $ppnAllias . '-' . $item->facetAlias . '/',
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
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getMenu('catalog_picture');
    if (!empty($menu))
    {
      $this->setCache($cacheKey, $menu);

      return $menu;
    }

    $menu = $this->getParameterMenu('picture', ['limit' => 10,]);

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogVidMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getMenu('catalog_vid');
    if (!empty($menu))
    {
      $this->setCache($cacheKey, $menu);

      return $menu;
    }

    $menu = $this->getParameterMenu('vid', ['order' => 't.name ASC']);

    $this->setCache($cacheKey, $menu);

    return $menu;
  }

  public function getCatalogBrandsMenu()
  {
    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if( $this->cacheExists($cacheKey) )
      return $this->getCache($cacheKey);

    $menu = $this->getMenu('catalog_brands');
    if (!empty($menu))
    {
      $this->setCache($cacheKey, $menu);

      return $menu;
    }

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
        'url' => $item->getUrl(),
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

    // TODO: Долгий запрос, хотя и кэшируется, эластик бы сюда...
    $sql = "
    SELECT DISTINCT p2v.`variant_id`
	FROM " . ProductParameter::table() . " p2v
        LEFT JOIN " . ProductParameterName::table() . " pn ON pn.id = p2v.param_id
        RIGHT JOIN " . ProductAssignment::table() . " a ON a.product_id = p2v.product_id
        WHERE pn.`key` = :key AND a.partition_id = :partition_id";
    $ids = Yii::app()->db->createCommand($sql)->queryColumn([':key' => $key, ':partition_id' => ProductPartition::OBOI_ID]);
    sort($ids, \SORT_NUMERIC);

    $criteria = $criteria instanceof CDbCriteria ? $criteria : (is_array($criteria) ? new CDbCriteria($criteria) : new CDbCriteria());
    //$criteria->compare('pn.key', $key);
    $criteria->compare('id', $ids);

    /** @var FilterHttpRequest $request */
    $routeUrl = Yii::app()->createUrl('product/partition', ['partition' => ProductPartition::findUrlById(ProductPartition::OBOI_ID)]);
    $request = Yii::app()->request;

    $rows = ProductParameterVariant::model()->findAll($criteria);
    foreach ($rows as $item)
    {
      if (!isset($ppnAllias))
      {
          $df = new DaoFacet();
          $data = $df->getParameterByAttributes(['parameter' => $item->param_id]);
          $ppnAllias = Arr::get($data, 'alias', $key, true);
      }

      /**
       * @var ProductParameterVariant $item
       */
      $menu[$item->id] = [
        'label' => $item->name,
        'position' => $item->position,
        'url' => (is_callable($urlCallback)) ? $urlCallback($item) : $request->getFilterUrl([$ppnAllias => $item->facetAlias], $routeUrl), // '/oboi/f/' . $ppnAllias . '-' . $item->facetAlias . '/',
      ];
    }

    return $menu;
  }
}
