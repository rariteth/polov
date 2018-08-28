<?php

/**
 * Class CollectionsService
 *
 * Максимально "жадный" загрузчик данных о всех коллекциях без ORM
 */
class CollectionsService implements Iterator
{
  static protected $instance;

  protected $productsCount;
  protected $filter;

  // Генератор
  protected $structure;
  protected $collectionIds;
  protected $categoryIds;
  protected $countryIds;
  protected $categories;
  protected $collections;
  protected $countries;

  // Итератор
  protected $items;
  protected $keys;
  protected $position;

  // Кэширование
  private $cachePrefix = 'CollectionsService';
  private $cacheExpire = 950;

  // Слежение за собой
  public $timeStart = 0;
  public $timeEnd = 0;
  public $isFromCache = false;

  /**
   * @return CollectionsService
   */
  public static function getInstance()
  {
    if (!(self::$instance instanceof self))
    {
      self::$instance = new self();
    }
    return self::$instance;
  }

  protected function __construct()
  {
    // не публичный конструктор
    // использовать строго CollectionsService::getInstance()

    $this->initFilter();
  }

  /**
   * Рассчитать кол-во активных артикулов в коллекциях
   *
   * @return array|int
   */
  public function getProductsCount($collectionId = null, $partitionId = null)
  {
    if (is_null($this->productsCount))
    {
      $cacheKey = $this->getKey(__METHOD__);
      if ($this->cacheExists($cacheKey))
      {
        $this->productsCount = $this->getCache($cacheKey);
      }
      else
      {
        $this->productsCount = array();

        $sql = "
      SELECT /*SQL_NO_CACHE*/ a.`partition_id`, a.`collection_id`, COUNT(a.`product_id`) as 'count'
      FROM " . ProductAssignment::table() . " a
        RIGHT JOIN " . Product::table() . " p ON p.id = a.product_id
      WHERE a.visible = 1 AND p.visible = 1 AND a.collection_id > 0
      GROUP BY a.`partition_id`, a.`collection_id`";

        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
          $this->productsCount[$row['collection_id']][$row['partition_id']] = (int) $row['count'];
        }

        $this->setCache($cacheKey, $this->productsCount);
      }
    }

    // Задана коллекция
    if (!is_null($collectionId))
    {
        if (!isset($this->productsCount[$collectionId]))
            return 0;

        // Задана коллекция, а операции с базовым разделом не требуются
        if (false == $partitionId)
            return $this->productsCount[$collectionId];

        // Задана коллекция и задан базовый раздел
        if (!is_null($partitionId))
        {
            if (isset($this->productsCount[$collectionId][$partitionId]))
                return $this->productsCount[$collectionId][$partitionId];
            else
                return 0;
        }

        // Задана коллекция, но не задан базовый раздел
        return array_sum($this->productsCount[$collectionId]);
    }

    // Коллекция не задана и операции с базовым разделом не требуются
    if (false == $partitionId)
    {
        return $this->productsCount;
    }

    // Коллекция не задана, но задан базовый раздел
    if (!is_null($partitionId))
    {
        $ret = array_filter(array_map(function ($collection) use ($partitionId)
        {
            return (int)Arr::getValue($collection, $partitionId, 0);
        }, $this->productsCount));
    }

    // Коллекция не задана и не задан базовый раздел
    return array_map('array_sum', $this->productsCount) ;
  }

  protected function initFilter()
  {
    if (is_null($this->filter))
    {
      $filter = Yii::app()->request->getUrlParams();

      if (!isset($filter['dump']))
        $filter['dump'] = '';

      $this->filter = $filter;
    }
  }

  /**
   * Проверка значений, указанных в фильтре, на допустимость
   *
   * @return bool
   */
  public function checkFilter()
  {
    $filter = $this->getFilter();

    // чтобы не дублировались URL's для "dump=all" и "dump не указан"
    if (!empty($filter['dump']) && 'stock' != $filter['dump'])
      return false;

    if (isset($filter['country']))
    {
      $countryModel = ProductCountry::model()->findByUrl($filter['country'], false);
      if (!$countryModel)
        return false;

      return $this->checkCombination($filter);
    }

    return true;
  }

  /**
   * Возвращает текущий фильтр, либо текущий фильтр смешанный с переданными значениями
   *
   * @param array $mergeWith
   * @return array
   */
  public function getFilter($mergeWith = array())
  {
    if (is_array($mergeWith) && !empty($mergeWith))
      return array_filter(array_merge($this->filter, $mergeWith));

    return $this->filter;
  }

  /**
   * Возвращает текущий URL фильтра, либо URL фильтра, где подмешаны переданные значения параметров
   *
   * @param array $mergeWith
   * @return string
   */
  public function getFilterUrl($mergeWith = array())
  {
    if (Yii::app()->request instanceof FilterHttpRequest)
    {
      return Yii::app()->request->getFilterUrl($this->getFilter($mergeWith));
    }

    return Yii::app()->controller->getCurrentUrl();
  }

  /**
   * Возвращает список для построения селекта по статусу
   *
   * @return array
   */
  public function getFilterDumpList()
  {
    $dump = Arr::get($this->getFilter(), 'dump', '');
    $country = Arr::get($this->getFilter(), 'country', '');

    $ret = array(
      'all' => array(
        'label' => 'Все',
        'value' => $this->getFilterUrl(['dump' => false]),
        'selected' => ('stock' != $dump),
      ),
      'stock' => array(
        'label' => 'На складе',
        'value' => $this->getFilterUrl(['dump' => 'stock']),
        'selected' => ('stock' == $dump),
      ),
    );

    if ('stock' != $dump && !empty($country))
    {
      if (!$this->checkCombination(['country' => $country, 'dump' => 'stock']))
        unset($ret['stock']);
    }

    return $ret;
  }

  /**
   * Проверим, существуют ли данные для выбранного фильтра
   *
   * @param array $params
   * @return bool
   */
  protected function checkCombination($filter = array())
  {
    if (is_null($filter['country']) || is_null($filter['dump']))
      return false;

    $cacheKey = $this->getKey(__METHOD__, func_get_args());
    if ($this->cacheExists($cacheKey))
    {
      $res = $this->getCache($cacheKey);
    }
    else
    {
      $collectionAliasOld = ProductCollection::model()->tableAlias;
      $collectionAlias = (ProductCollection::model()->tableAlias = 'collection');
      $collectionScope = ProductCollection::model()->defaultScope();

      $countryAliasOld = ProductCountry::model()->tableAlias;
      $countryAlias = (ProductCountry::model()->tableAlias = 'country');
      $countryScope = ProductCountry::model()->defaultScope();

      $sql = "SELECT 1 as 'exists'
        FROM " .ProductAssignment::table() . " a
          INNER JOIN " . ProductCollection::table() . " AS {$collectionAlias} ON a.`collection_id` = {$collectionAlias}.`id`
          INNER JOIN " . ProductCountry::table() . " AS {$countryAlias} ON a.`country_id` = {$countryAlias}.`id`
        WHERE
          a.`visible` = 1 "
          . ('stock' == $filter['dump'] ? " AND {$collectionAlias}.`dump` = 1" : '')
          . " AND {$countryAlias}.`url` = :country
          " . (!empty($collectionScope['condition']) ? 'AND ' . $collectionScope['condition'] : '') . "
          " . (!empty($countryScope['condition']) ? 'AND ' . $countryScope['condition'] : '') . "
        LIMIT 1
       ";
      $res = Yii::app()->db->createCommand($sql)->queryRow(true, [':country' => $filter['country']]);

      ProductCountry::model()->tableAlias = $countryAliasOld;
      ProductCollection::model()->tableAlias = $collectionAliasOld;

      $this->setCache($cacheKey, $res);
    }

    return (bool) $res['exists'];
  }

  /**
   * Возвращает список для построения селекта по странам
   *
   * @return array
   */
  public function getFilterCountryList()
  {
    static $countries;
    if (is_null($countries))
    {
      $countries = array();

      $filter = $this->getFilter();
      $where = array();

      $countryAliasOld = ProductCountry::model()->tableAlias;
      $countryAlias = (ProductCountry::model()->tableAlias = 'country');

      $countryScope = ProductCountry::model()->defaultScope();
      if (!empty($countryScope['condition']))
        $where[] = $countryScope['condition'];

      if ('stock' == $filter['dump'])
      {
        $collectionAliasOld = ProductCollection::model()->tableAlias;
        $collectionAlias = (ProductCollection::model()->tableAlias = 'collections');
        $stockScope = ProductCollection::model()->defaultScope();

        $sql = "SELECT DISTINCT a.`country_id`
          FROM " . ProductCollection::table() . " AS {$collectionAlias}
            INNER JOIN " . ProductAssignment::table() . " a ON a.`collection_id` = {$collectionAlias}.`id`
          WHERE {$collectionAlias}.`dump` = 1
          " . (!empty($stockScope['condition']) ? 'AND ' . $stockScope['condition'] : '') . "
          ";
        $where[] = "{$countryAlias}.`id` IN (" . $sql . ")";

        ProductCollection::model()->tableAlias = $collectionAliasOld;
      }


      $sql = "SELECT {$countryAlias}.`id`, {$countryAlias}.`name`, {$countryAlias}.`url`, fvt.`alias`
        FROM " . ProductCountry::table() . " AS {$countryAlias}
            LEFT JOIN " . DaoFacet::FACETED_VARIANT_TABLE . " fvt ON fvt.parameter = 'country_id' AND fvt.variant = {$countryAlias}.id
        " . (!empty($where) ? 'WHERE ' . implode(' AND ', $where) : '') . "
        " . (!empty($countryScope['order']) ? 'ORDER BY ' . $countryScope['order'] : '') . "
        ";
      $reader = Yii::app()->db->createCommand($sql)->query();
      while ($row = $reader->read())
      {
        $countries[$row['id']] = $row;
      }
      ProductCountry::model()->tableAlias = $countryAliasOld;
    }

    $country = Arr::get($this->getFilter(), 'country', '');
    $ret = array(
      array(
        'label' => 'Страна',
        'value' => $this->getFilterUrl(['country' => false]),
        'selected' => empty($country),
      ),
    );
    foreach ($countries as $row)
    {
      //$alias = Arr::get($row, 'alias', $row['id'], true);
        $alias = $row['url'];
      $ret[] = array(
        'label' => $row['name'],
        'value' => $this->getFilterUrl(['country' => $alias]),
        'selected' => ($country == $row['url']),
      );
    }

    return $ret;
  }

  public function initItems()
  {
    if (is_null($this->items))
    {
      $this->timeStart = microtime(true);

      $this->items = array();

      $cacheArgs = [
        'filter' => $this->getFilter(),
      ];
      $cacheKey = $this->getKey(__METHOD__, $cacheArgs);

      if ($this->cacheExists($cacheKey))
      {
        /**
         * Загрузка полностью собранных данных для страницы из кэша
         */
        $this->initFromCache($cacheKey);
      }
      else
      {
        /**
         * Подготовка данных для страницы и помещение в кэш
         */
        $this->initStructure();
        $this->initCategories();
        $this->initCollections();
        $this->initCountries();

        $request = (Yii::app()->request instanceof FilterHttpRequest ? Yii::app()->request : null);

        $categoryParameter = ProductCategory::model()->getParameter();
        $collectionParameter = ProductCollection::model()->getParameter();

        $this->items = array();
        foreach ($this->categories as $key => $category)
        {
          $structure = $this->structure[$key];
          $country = $this->countries[$structure['country_id']];

          $route = 'product/partition';
          $actionParams = ['partition' => 'oboi'];
          $routeUrl = Yii::app()->createUrl($route, $actionParams);

          $filterParams = [
              $categoryParameter  => $category['alias'],
          ];

          $ret = array(
            'name' => $category['name'],
            //'url' => $controller->createUrl('product/category', ['category' => $category['url']]),
            'url' => ($request ? $request->getFilterUrl($filterParams, $routeUrl) : ''),
            'country' => array(
              'name' => $country['name'],
            ),
            'items' => array(),
          );

          $collectionIds = array_intersect(array_keys($this->collections), $structure['items']);
          /**
           * @var SingleImageBehavior $imageBehavior
           */
          $imageBehavior = ProductCollection::model()->asa('imageBehavior');
          foreach ($collectionIds as $id)
          {
            $imageObject = new FSingleImage($this->collections[$id]['img'], $imageBehavior->path, $imageBehavior->types, $imageBehavior->defaultImage);

            $filterParams = [
              $categoryParameter => $category['alias'],
              $collectionParameter => $this->collections[$id]['alias'],
            ];

            $ret['items'][$id] = array(
              'name' => $this->collections[$id]['name'],
              //'url' => Yii::app()->createUrl('product/collectionCategory', ['category' => $category['url'], 'collection' => $this->collections[$id]['url']]),
              'url' => ($request ? $request->getFilterUrl($filterParams, $routeUrl) : ''),
              'image' => $imageObject,
            );
          }

          $this->items[$key] = $ret;
        }
        $this->saveToCache($cacheKey);
      }

      /**
       * Инициализация итератора в real-time
       */
      $this->initIterator();

      $this->timeEnd = microtime(true);
    }
  }

  /**
   * Вытаскивает из БД связи Бренд-Коллекция-Страна и минимально необходимые данные сущностей
   */
  protected function initStructure()
  {
    if (is_null($this->structure))
    {
      $this->structure = array();
      $dump = Arr::get($this->getFilter(), 'dump', '');
      $country = Arr::get($this->getFilter(), 'country', '');

      $sql = "
      SELECT DISTINCT 
        a.`category_id`,
        a.`collection_id`,
        a.`country_id`
      FROM " . ProductAssignment::table() . " a
        INNER JOIN " . ProductCategory::table() . " category ON a.`category_id` = category.`id`
        INNER JOIN " . ProductCollection::table() . " collection ON a.`collection_id` = collection.`id`
        INNER JOIN " . ProductCountry::table() . " country ON a.`country_id` = country.`id`
      WHERE
        a.`visible` = 1
        AND category.`visible` = 1
        AND collection.`visible` = 1
        AND country.`visible` = 1
        " . ('stock' == $dump ? "AND collection.`dump` = 1" : '') . "
        " . (!empty($country) ? "AND country.`url` = :country " : '') . "
      ";
      $reader = Yii::app()->db->createCommand($sql)->query([':country' => $country]);
      while ($row = $reader->read())
      {
        $categoryId = $row['category_id'];
        $collectionId = $row['collection_id'];
        $countryId = $row['country_id'];

        if (!isset($this->collectionIds[$collectionId]))
          $this->collectionIds[$collectionId] = $collectionId;

        if (!isset($this->categoryIds[$categoryId]))
          $this->categoryIds[$categoryId] = $categoryId;

        if (!isset($this->countryIds[$countryId]))
          $this->countryIds[$countryId] = $countryId;

        if (!isset($this->structure[$categoryId]))
        {
          $this->structure[$categoryId] = array(
            'country_id' => $countryId,
            'items' => array(),
          );
        }

        $this->structure[$categoryId]['items'][] = $collectionId;
      }

      if (!empty($this->structure))
      {
          array_filter($this->structure, function ($element)
          {
              return !empty($element['items']);
          });
      }
    }
  }

  /**
   * Получить идентификаторы полей, которые хранятся в кэше
   *
   * @return string[]
   */
  protected function getCacheDataKeys()
  {
    return [
      'items',
    ];

    /*
    return [
      'structure',
      'countries',
      'countryIds',
      'categories',
      'categoryIds',
      'collections',
      'collectionIds',
    ];
    */
  }

  /**
   * Инициализировать из кэша
   *
   * @param string $cacheKey
   * @return bool
   */
  protected function initFromCache($cacheKey)
  {
    if ($this->cacheExists($cacheKey))
    {
      $cache = $this->getCache($cacheKey);
      foreach ($this->getCacheDataKeys() as $k)
      {
        $this->$k = Arr::get($cache, $k, []);
      }
      $this->timeEnd = microtime(true);
      $this->isFromCache = true;

      return true;
    }

    return false;
  }

  /**
   * Сохранить в кэш
   *
   * @param string $cacheKey
   */
  protected function saveToCache($cacheKey)
  {
    $cache = array();
    foreach ($this->getCacheDataKeys() as $k)
    {
      $cache[$k] = $this->$k;
    }
    $this->setCache($cacheKey, $cache);
  }

  /**
   * Вытаскивает из БД минимально необходимые данные Брендов
   */
  protected function initCategories()
  {
    if (is_null($this->categories))
    {
      $this->categories = array();
      if (!empty($this->categoryIds))
      {
        sort($this->categoryIds, \SORT_NUMERIC);

        $aliases = [];
        $variantTable = DaoFacet::FACETED_VARIANT_TABLE;
        $parameter = ProductCategory::model()->getParameter();
        $sql = "SELECT `variant`, `alias` FROM {$variantTable}
          WHERE `parameter` = '$parameter'
            AND `variant` IN (" . implode(',', $this->categoryIds) . ")
          LIMIT " . count($this->categoryIds);
        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
            $aliases[$row['variant']] = $row['alias'];
        }

        $defScope = ProductCategory::model()->defaultScope();
        $sql = "SELECT `id`, `name`, `url` 
          FROM " . ProductCategory::table() . " AS " . ProductCategory::model()->tableAlias . "
          WHERE `id` IN (" . implode(',', $this->categoryIds) . ")
          " .  (!empty($defScope['order']) ? 'ORDER BY ' . $defScope['order'] : '') .  "
          LIMIT " . count($this->categoryIds);
        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
          $row['alias'] = isset($aliases[$row['id']]) ? $aliases[$row['id']] : $row['id'];
          $this->categories[$row['id']] = $row;
        }
      }
    }
  }

  /**
   * Вытаскивает из БД минимально необходимые данные Коллекций
   */
  protected function initCollections()
  {
    if (is_null($this->collections))
    {
      $this->collections = array();
      if (!empty($this->collectionIds))
      {
        sort($this->collectionIds, \SORT_NUMERIC);

          $aliases = [];
          $variantTable = DaoFacet::FACETED_VARIANT_TABLE;
          $parameter = ProductCollection::model()->getParameter();
          $sql = "SELECT `variant`, `alias` FROM {$variantTable}
          WHERE `parameter` = '$parameter'
            AND `variant` IN (" . implode(',', $this->categoryIds) . ")
          LIMIT " . count($this->categoryIds);
          $reader = Yii::app()->db->createCommand($sql)->query();
          while ($row = $reader->read())
          {
              $aliases[$row['variant']] = $row['alias'];
          }

        $defScope = ProductCollection::model()
          ->defaultScope();
        $imgBehParams = ProductCollection::model()
          ->behaviors()['imageBehavior'];
        $sql = "SELECT `id`, `name`, `url`, `img`
          FROM " . ProductCollection::table() . " AS " . ProductCollection::model()->tableAlias . "
          WHERE id IN (" . implode(',', $this->collectionIds) . ") AND discontinued = 0 
          " . (!empty($defScope['order']) ? ' ORDER BY ' . $defScope['order'] : '') . "
          LIMIT " . count($this->collectionIds);
        $reader = Yii::app()->db->createCommand($sql)
          ->query();
        while ($row = $reader->read())
        {
          $row['image'] = new FSingleImage($row['img'], $imgBehParams['path']);
          $row['alias'] = isset($aliases[$row['id']]) ? $aliases[$row['id']] : $row['id'];
          $this->collections[$row['id']] = $row;
        }
      }
    }
  }

  /**
   * Вытаскивает из БД минимально необходимые данные Стран
   */
  protected function initCountries()
  {
    if (is_null($this->countries))
    {
      $this->countries = array();
      if (!empty($this->countryIds))
      {
        sort($this->countryIds, \SORT_NUMERIC);

        $defScope = ProductCountry::model()->defaultScope();
        $sql = "SELECT `id`, `name`, `url` 
        FROM " . ProductCountry::table() . " AS " . ProductCountry::model()->tableAlias . "
        WHERE id IN (" . implode(',', $this->countryIds) . ")
        " . (!empty($defScope['order']) ? 'ORDER BY ' . $defScope['order'] : '') . "
        ";
        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
          $this->countries[$row['id']] = $row;
        }
      }
    }
  }

  /**
   * Первичная настройка итератора
   */
  protected function initIterator()
  {
    $this->keys = array_keys($this->items);
    $this->position = 0;
  }

  protected function keyOfPos()
  {
    $this->initItems();
    return Arr::get($this->keys, $this->position, null);
  }

  /**
   * Собирает в единую структуру инфу по конкретному Бренду из всех источников
   *
   * @return array
   */
  public function current()
  {
    return $this->items[$this->keyOfPos()];
  }

  public function next()
  {
    ++$this->position;
  }

  public function key()
  {
    return $this->position;
  }

  public function valid()
  {
    return isset($this->items[$this->keyOfPos()]);
  }

  public function rewind()
  {
    $this->position = 0;
  }

  /**
   * Генерирует ключ для кэширования
   *
   * @param string $method
   * @param array $args = []
   * @return string
   */
  protected function getKey($method, $args = [])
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

}