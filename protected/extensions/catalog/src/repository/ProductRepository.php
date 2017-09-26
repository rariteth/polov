<?php
namespace argilla\catalog\repository;

use argilla\catalog\dto\Category;
use argilla\catalog\dto\Country;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\ProductParameter;
use argilla\catalog\dto\Section;
use argilla\catalog\dto\Type;
use argilla\catalog\dto\Volume;
use argilla\catalog\dto\Year;
use CDbConnection;
use ElisDN\Hydrator\Hydrator;

class ProductRepository
{
  /** @var  \CDbConnection */
  private $db;

  /** @var Hydrator  */
  private $hydrator;

  /** @var int Количество записей используемое в итераторе */
  private $iterationSize;

  /**
   * ProductRepository constructor.
   *
   * @param \CDbConnection $db
   * @param int $iterationSize
   */
  public function __construct(\CDbConnection $db, $iterationSize = 500)
  {
    $this->db = $db;
    $this->iterationSize = $iterationSize;
    $this->hydrator = new Hydrator();
  }
  
  /**
   * @param array $query
   *
   * @return \Generator | Product[]
   */
  public function findProducts($query = [])
  {
    $command = $this->find('{{product}} as product', $query);

    $dataProvider = new \CSqlDataProvider($command, [
      'totalItemCount' => $this->find('{{product}} as product', $query)->select('COUNT(*)')->queryScalar(),
      'pagination' => [
        'pageSize' => $this->iterationSize,
      ],
    ]);

    $currentPage = null;
    $iterator = new \CDataProviderIterator($dataProvider, $this->iterationSize);
    foreach ($iterator as $row) {
      if($iterator->dataProvider->pagination->currentPage !== $currentPage) {
        $currentPage = $iterator->dataProvider->pagination->currentPage;
        $keys = $iterator->dataProvider->getKeys(true);
        $assignments = $this->fetchAssignments(['where' => ['in', 'a.product_id', $keys]]);
        $parameters = $this->fetchParameters(['where' => ['in', 'param.product_id', $keys]]);
        $volumes = $this->fetchVolumes(['where' => ['in', 'product.id', $keys]]);
      }

      $assignment = isset($assignments[$row['id']]) ? $assignments[$row['id']] : [];

      yield $this->hydrator->hydrate(Product::class, [
        'id' => $row['id'],
        'syncId' => $row['sync_id'],
        'articul' => $row['articul'],
        'price' => $row['price'],
        'position' => $row['position'],
        'visible' => $row['visible'],
        'dump' => $row['dump'],
        'url' => $row['url'],
        'name' => $row['name'],
        'nameAlternative' => $row['alt_name'],
        'notice' => $row['notice'],
        'content' => $row['content'],
        'noticeBrand' => $row['notice_brand'],
        'section' => $assignment['section'] ? : null,
        'type' => $assignment['type'] ? : null,
        'category' => $assignment['category'] ? : null,
        'year' => $assignment['year'] ? : null,
        'country' => $assignment['country'] ? : null,
        'volume' => isset($volumes[$row['volume_id']]) ? $volumes[$row['volume_id']] : null,
        'parameters' => isset($parameters[$row['id']]) ? $parameters[$row['id']] : null,
      ]);
    }
  }
  
  /**
   * @param array $query
   *
   * @return array
   */
  protected function fetchAssignments($query = [])
  {
    $assignments = [];

    $command = $this->find('{{product_assignment}} as a', $query)
      ->leftJoin('{{product_section}} as section', 'section.id = a.section_id')
      ->leftJoin('{{product_type}} as type', 'type.id = a.type_id')
      ->leftJoin('{{product_category}} as category', 'category.id = a.category_id')
      ->leftJoin('{{product_country}} as country', 'country.id = a.country_id')
      ->leftJoin('{{product_year}} as year', 'year.id = a.year_id')
      ->select([
        'section.id as section_id',
        'section.url as section_url',
        'section.name as section_name',

        'type.id as type_id',
        'type.url as type_url',
        'type.name as type_name',

        'category.id as category_id',
        'category.url as category_url',
        'category.name as category_name',

        'country.id as country_id',
        'country.url as country_url',
        'country.name as country_name',

        'year.id as year_id',
        'year.url as year_url',
        'year.name as year_name',

        'a.product_id as product_id',
      ]);

    foreach ($command->queryAll() as $row) {

      /** @var Section $section */
      $section = empty($row['section_id']) ? null : $this->hydrator->hydrate(Section::class, [
        'id' => $row['section_id'],
        'name' => $row['section_name'],
        'url' => $row['section_url'],
      ]);

      /** @var Type $type */
      $type = empty($row['type_id']) ? null : $this->hydrator->hydrate(Type::class, [
        'id' => $row['type_id'],
        'name' => $row['type_name'],
        'url' => $row['type_url'],
      ]);

      /** @var Category $category */
      $category = empty($row['category_id']) ? null : $this->hydrator->hydrate(Category::class, [
        'id' => $row['category_id'],
        'name' => $row['category_name'],
        'url' => $row['category_url'],
      ]);

      /** @var Year $year */
      $year = empty($row['year_id']) ? null : $this->hydrator->hydrate(Year::class, [
        'id' => $row['year_id'],
        'name' => $row['year_name'],
        'url' => $row['year_url'],
      ]);

      /** @var Country $country */
      $country = empty($row['country_id']) ? null : $this->hydrator->hydrate(Country::class, [
        'id' => $row['country_id'],
        'name' => $row['country_name'],
        'url' => $row['country_url'],
      ]);

      $assignments[$row['product_id']] = [
        'section' => $section,
        'type' => $type,
        'category' => $category,
        'year' => $year,
        'country' => $country,
      ];
    }
    return $assignments;
  }

  /**
   * @param array $query
   *
   * @return ProductParameter[] | array
   */
  protected function fetchParameters($query = [])
  {
    $parameters = [];

    $command = $this->find('{{product_param}} as param', $query)
      ->leftJoin('{{product_param_name}} as pname', 'pname.id = param.param_id')
      ->leftJoin('{{product_param_variant}} as pvar', 'pvar.id = param.variant_id')
      ->select([
        'param.product_id',
        'pname.id',
        'pname.name',
        'pname.type',
        'pname.key',
        new \CDbExpression('IF(param.value != "", param.value, GROUP_CONCAT(pvar.name)) AS value'),
      ])
      ->group('param.product_id, param.param_id');

    foreach($command->queryAll() as $row) {
      /** @var ProductParameter $parameter */
      $parameter = $this->hydrator->hydrate(ProductParameter::class, [
        'id' => $row['id'],
        'name' => $row['name'],
        'type' => $row['type'],
        'value' => explode(',', $row['value']),
      ]);
      if(!isset($parameters[$row['product_id']])) {
        $parameters[$row['product_id']] = [];
      }
      $parameters[$row['product_id']][$parameter->id] = $parameter;
    }
    return $parameters;
  }

  /**
   * @param array $query
   *
   * @return Volume[]
   */
  protected function fetchVolumes($query = [])
  {
    $command = $this->find('{{product_volume}} as volume', $query)
      ->leftJoin('{{product}} as product', 'product.volume_id = volume.id')
      ->select('volume.*');

    $volumes = [];
    foreach ($command->queryAll() as $row) {
      if(!isset($volumes[(int)$row['id']])) {
        $volumes[$row['id']] = $this->hydrator->hydrate(Volume::class, [
          'id' => (int) $row['id'],
          'name' => $row['name']
        ]);
      }
    }
    return $volumes;
  }

  /**
   * @param $table
   * @param array $query
   *
   * @return \CDbCommand
   */
  protected function find($table, $query = [])
  {
    return new \CDbCommand($this->db, array_merge(['from' => $table], $query));
  }
}