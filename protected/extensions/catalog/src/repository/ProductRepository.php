<?php
namespace argilla\catalog\repository;

use argilla\catalog\dto\Category;
use argilla\catalog\dto\Country;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\ProductAssignment;
use argilla\catalog\dto\ProductAvailable;
use argilla\catalog\dto\ProductContent;
use argilla\catalog\dto\Section;
use argilla\catalog\dto\Type;
use argilla\catalog\dto\Year;
use CDbConnection;

class ProductRepository
{
  /** @var  \CDbConnection */
  protected $db;

  /** @var int */
  protected $pageSize = 200;

  /**
   * ProductRepository constructor.
   *
   * @param \CDbConnection $db
   */
  public function __construct(\CDbConnection $db)
  {
    $this->db = $db;
  }

  public function findProducts()
  {
    return $this->findProductsByCondition();
  }

  public function findProductsByCondition($conditions = null, $params = [])
  {
    $dataProvider = new \CSqlDataProvider($this->findCommand('{{product}}', $conditions, $params), [
      'totalItemCount' => $this->findCommand('{{product}}', $conditions, $params)->select('COUNT(*)')->queryScalar(),
      'pagination' => [
        'pageSize' => $this->pageSize,
      ],
    ]);
    $currentPage = null;
    $assignments = [];

    $iterator = new \CDataProviderIterator($dataProvider, $this->pageSize);
    foreach($iterator as $row)
    {
      if( $iterator->dataProvider->pagination->currentPage !== $currentPage) {
        $currentPage = $iterator->dataProvider->pagination->currentPage;
        $assignments = $this->fetchProductAssignments(['in', 'a.product_id', $iterator->dataProvider->getKeys(true)]);
        $assignments = \Arr::index($assignments, 'product_id');
      }
      yield $this->product($row, isset($assignments[$row['id']]) ? $assignments[$row['id']] : null);
    }
  }

  protected function fetchProductAssignments($conditions = null, $params = [])
  {
    $command = $this->findCommand('{{product_assignment}} as a', $conditions, $params)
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
    return $command->queryAll();
  }

  /**
   * @param $productRow
   * @param null $assignmentRow
   *
   * @return Product
   */
  protected function product($productRow, $assignmentRow = null)
  {
    $productContent = new ProductContent(
      $productRow['url'],
      $productRow['name'],
      $productRow['alt_name'],
      $productRow['notice'],
      $productRow['content'],
      $productRow['notice_brand']
    );

    $productAvailable = new ProductAvailable(
      $productRow['position'],
      $productRow['visible'],
      $productRow['dump']
    );

    return new Product(
      $productRow['id'],
      $productRow['sync_id'],
      $productRow['articul'],
      $productRow['price'],
      $productAvailable,
      $productContent,
      $assignmentRow ? $this->productAssignment($assignmentRow) : null
    );
  }

  /**
   * @param $row
   *
   * @return ProductAssignment
   */
  protected function productAssignment($row)
  {
    $section = empty($row['section_id']) ? null : new Section($row['section_id'], $row['section_name'], $row['section_url']);
    $type = empty($row['type_id']) ? null : new Type($row['type_id'], $row['type_name'], $row['type_url']);
    $category = empty($row['category_id']) ? null : new Category($row['category_id'], $row['category_name'], $row['category_url']);
    $country = empty($row['country_id']) ? null : new Country($row['country_id'], $row['country_name'], $row['country_url']);
    $year = empty($row['year_id']) ? null : new Year($row['year_id'], $row['year_name'], $row['year_url']);
    return new ProductAssignment($section, $type, $category, $country, $year);
  }

  /**
   * @param $table
   * @param null $conditions
   * @param array $params
   *
   * @return \CDbCommand
   */
  protected function findCommand($table, $conditions = null, $params = [])
  {
    $command = $this->db->createCommand();
    $command->from($table);
    if($conditions !== null) {
      $command->andWhere($conditions, $params);
    }
    return $command;
  }
}