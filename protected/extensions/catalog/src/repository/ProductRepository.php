<?php
namespace argilla\catalog\repository;

use argilla\catalog\dto\Category;
use argilla\catalog\dto\Country;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\Section;
use argilla\catalog\dto\Type;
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
    $dataProvider = new \CSqlDataProvider($this->find('{{product}} as product', $query), [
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
        'section' => $assignment['section'] ?: null,
        'type' => $assignment['type'] ?: null,
        'category' => $assignment['category'] ?: null,
        'year' => $assignment['year'] ?: null,
        'country' => $assignment['country'] ?: null,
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