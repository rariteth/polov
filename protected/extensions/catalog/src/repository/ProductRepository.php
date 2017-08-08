<?php
namespace argilla\catalog\repository;

use argilla\catalog\dto\Category;
use argilla\catalog\dto\Product;
use argilla\catalog\dto\ProductAssignment;
use argilla\catalog\dto\ProductContent;
use argilla\catalog\dto\Section;
use argilla\catalog\dto\Type;
use argilla\catalog\dto\Year;
use CDbConnection;

class ProductRepository
{
  /** @var  \CDbConnection */
  protected $db;

  /**
   * ProductRepository constructor.
   *
   * @param \CDbConnection $db
   */
  public function __construct(\CDbConnection $db)
  {
    $this->db = $db;
  }

  /**
   * @param null $conditions
   * @param array $params
   *
   * @return Product[]
   */
  public function findProductAll($conditions = null, $params = [], $pageSize = 200)
  {
    $dataProvider = new \CSqlDataProvider($this->findCommand('{{product}}', $conditions, $params), [
      'totalItemCount' => $this->findCommand('{{product}}', $conditions, $params)->select('COUNT(*)')->queryScalar(),
      'pagination' => [
        'pageSize' => $pageSize,
      ],
    ]);
    $page = null;
    $assignments = [];
    $iterator = new \CDataProviderIterator($dataProvider, $pageSize);
    foreach ($iterator as $row) {
      if( $iterator->dataProvider->pagination->currentPage !== $page) {
        $page = $iterator->dataProvider->pagination->currentPage;
        $assignments = $this->findAssignmentsAll(['in', 'a.product_id', $iterator->dataProvider->getKeys(true)]);
      }
      $content = new ProductContent($row['name'], $row['notice'], $row['content'], $row['notice_brand']);
      yield new Product(
        $row['id'],
        $row['sync_id'],
        $row['url'],
        $row['articul'],
        $row['price'],
        $content,
        isset($assignments[$row['id']]) ? $assignments[$row['id']] : null
      );
    }

    /*
    $totalItemsCount = $this->findCommand('{{product}}', $conditions, $params)->select('COUNT(*)')->queryScalar();
    $currentPage = 1;
    $maxPage = round($totalItemsCount/$pageSize);
    while($currentPage <= $maxPage) {
      $currentPage++;
      $rows = $this->findCommand('{{product}}', $conditions, $params)->limit($pageSize, $pageSize * $currentPage)->queryAll();
      $keys = array_column($rows, 'id');
      $assignments = $this->findAssignmentsAll(['in', 'a.product_id', $keys]);
      foreach($rows as $row) {
        $content = new ProductContent($row['name'], $row['notice'], $row['content'], $row['notice_brand']);

        yield new Product(
          $row['id'],
          $row['sync_id'],
          $row['url'],
          $row['articul'],
          $row['price'],
          $content,
          isset($assignments[$row['id']]) ? $assignments[$row['id']] : null
        );
      }
    }
    */
  }

  public function findAssignmentsAll($conditions = null, $params = [])
  {
    $command = $this->findCommand('{{product_assignment}} as a', $conditions, $params)
      ->leftJoin('{{product_section}} as section', 'section.id = a.section_id')
      ->leftJoin('{{product_type}} as type', 'type.id = a.type_id')
      ->leftJoin('{{product_category}} as category', 'category.id = a.category_id')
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

        'year.id as year_id',
        'year.url as year_url',
        'year.name as year_name',

        'a.product_id as product_id',
      ]);
    $assignments = [];
    foreach ($command->queryAll() as $row) {
      $section = empty($row['section_id']) ? null : new Section($row['section_id'], $row['section_name'], $row['section_url']);
      $type = empty($row['type_id']) ? null : new Type($row['type_id'], $row['type_name'], $row['type_url']);
      $category = empty($row['category_id']) ? null : new Category($row['category_id'], $row['category_name'], $row['category_url']);
      $year = empty($row['year_id']) ? null : new Year($row['year_id'], $row['year_name'], $row['year_url']);
      $assignments[$row['product_id']] = new ProductAssignment($section, $type, $category, $year);
    }

    return $assignments;
  }

  /**
   * @param null $conditions
   * @param array $params
   *
   * @return Section[]
   */
  public function findSectionAll($conditions = null, $params = [])
  {
    return array_map(function($row) {
      return new Section($row['id'], $row['name'], $row['url']);
    }, $this->findCommand('{{product_section}}', $conditions, $params)->queryAll());
  }

  /**
   * @param null $conditions
   * @param array $params
   *
   * @return Type[]
   */
  public function findTypeAll($conditions = null, $params = [])
  {
    return array_map(function($row) {
      return new Type($row['id'], $row['name'], $row['url']);
    }, $this->findCommand('{{type}}', $conditions, $params)->queryAll());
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