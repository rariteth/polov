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
  protected $structure;
  protected $collectionIds;
  protected $categoryIds;
  protected $countryIds;
  protected $categories;
  protected $collections;
  protected $countries;

  protected $keys;
  protected $position;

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
    // использовать строго CollectionsService::instance()

    $this->initFilter();
  }

  /**
   * Рассчитать кол-во активных артикулов в коллекциях
   *
   * @return array
   */
  public function getProductsCount($collectionId = null)
  {
    if (is_null($this->productsCount))
    {
      $this->productsCount = array();

      $sql = "
      SELECT /*SQL_NO_CACHE*/ a.`collection_id`, COUNT(a.`product_id`) as 'count'
      FROM " . ProductAssignment::table() . " a
        RIGHT JOIN " . Product::table() . " p ON p.id = a.product_id
      WHERE a.visible = 1 AND p.visible = 1 AND a.collection_id > 0
      GROUP BY a.`collection_id`";

      $reader = Yii::app()->db->createCommand($sql)->query();
      while ($row = $reader->read())
      {
        $this->productsCount[$row['collection_id']] = (int) $row['count'];
      }
    }

    if (!is_null($collectionId))
      return (isset($this->productsCount[$collectionId]) ? $this->productsCount[$collectionId] : 0);

    return $this->productsCount;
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
          a.`visible` = 1 AND {$collectionAlias}.`warehouse_use` " . ('stock' == $filter['dump'] ? '=' : '<>') . " 1 AND {$countryAlias}.`url` = :country
          " . (!empty($collectionScope['condition']) ? 'AND ' . $collectionScope['condition'] : '') . "
          " . (!empty($countryScope['condition']) ? 'AND ' . $countryScope['condition'] : '') . "
        LIMIT 1
       ";
    $res = Yii::app()->db->createCommand($sql)->queryRow(true, [':country' => $filter['country']]);

    ProductCountry::model()->tableAlias = $countryAliasOld;
    ProductCollection::model()->tableAlias = $collectionAliasOld;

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
          WHERE {$collectionAlias}.`warehouse_use` = 1
          " . (!empty($stockScope['condition']) ? 'AND ' . $stockScope['condition'] : '') . "
          ";
        $where[] = "{$countryAlias}.`id` IN (" . $sql . ")";

        ProductCollection::model()->tableAlias = $collectionAliasOld;
      }


      $sql = "SELECT {$countryAlias}.`id`, {$countryAlias}.`name`, {$countryAlias}.`url` 
        FROM " . ProductCountry::table() . " AS {$countryAlias}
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
      $ret[] = array(
        'label' => $row['name'],
        'value' => $this->getFilterUrl(['country' => $row['url']]),
        'selected' => ($country == $row['url']),
      );
    }

    return $ret;
  }

  /**
   * Вытаскивает из БД связи Бренд-Коллекция-Страна и минимально необходимые данные сущностей
   */
  protected function initStructure()
  {
    if (is_null($this->structure))
    {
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
        " . ('stock' == $dump ? "AND collection.`warehouse_use` = 1" : '') . "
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

      array_filter($this->structure, function ($element)
      {
        return !empty($element['items']);
      });

      $this->initCategories();
      $this->initCollections();
      $this->initCountries();
    }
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
        $defScope = ProductCategory::model()->defaultScope();
        $sql = "SELECT `id`, `name`, `url` 
          FROM " . ProductCategory::table() . " AS " . ProductCategory::model()->tableAlias . "
          WHERE id IN (" . implode(',', $this->categoryIds) . ")
          " . (!empty($defScope['order']) ? 'ORDER BY ' . $defScope['order'] : '') .  "
          LIMIT " . count($this->categoryIds);
        $reader = Yii::app()->db->createCommand($sql)->query();
        while ($row = $reader->read())
        {
          $this->categories[$row['id']] = $row;
        }
      }
    }

    $this->keys = array_keys($this->categories);
    $this->position = 0;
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
        $defScope = ProductCollection::model()
          ->defaultScope();
        $imgBehParams = ProductCollection::model()
          ->behaviors()['imageBehavior'];
        $sql = "SELECT `id`, `name`, `url`, `img`
          FROM " . ProductCollection::table() . " AS " . ProductCollection::model()->tableAlias . "
          WHERE id IN (" . implode(',', $this->collectionIds) . ")
          " . (!empty($defScope['order']) ? 'ORDER BY ' . $defScope['order'] : '') . "
          LIMIT " . count($this->collectionIds);
        $reader = Yii::app()->db->createCommand($sql)
          ->query();
        while ($row = $reader->read())
        {
          $row['image'] = new FSingleImage($row['img'], $imgBehParams['path']);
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

  protected function keyOfPos()
  {
    $this->initStructure();
    return Arr::get($this->keys, $this->position, null);
  }

  public function current()
  {
    $key = $this->keyOfPos();
    $category = $this->categories[$key];
    $structure = $this->structure[$key];
    $country = $this->countries[$structure['country_id']];

    $controller = Yii::app()->controller;

    $ret = array(
      'name' => $category['name'],
      'url' => $controller->createUrl('product/category', ['category' => $category['url']]),
      'country' => array(
        'name' => $country['name'],
      ),
      'items' => array(),
    );

    $collectionIds = array_intersect(array_keys($this->collections), $structure['items']);
    /**
     * @var SingleImageBehavior $beh
     */
    $beh = ProductCollection::model()->asa('imageBehavior');
    foreach ($collectionIds as $id)
    {
      $ret['items'][$id] = array(
        'name' => $this->collections[$id]['name'],
        'url' => $controller->createUrl('product/collectionCategory', ['category' => $category['url'], 'collection' => $this->collections[$id]['url']]),
        'image' => new FSingleImage($this->collections[$id]['img'], $beh->path, $beh->types, $beh->defaultImage),
        'count' => $this->getProductsCount($id),
      );
    }

    return $ret;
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
    return isset($this->categories[$this->keyOfPos()]);
  }

  public function rewind()
  {
    $this->position = 0;
  }


}