<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 17:57)
 */

namespace argilla\catalog\yml\repository;


use argilla\catalog\yml\entity\assignment\Assignments;
use argilla\catalog\yml\entity\assignment\Category;
use argilla\catalog\yml\entity\assignment\Collection;
use argilla\catalog\yml\entity\assignment\Partition;

class ProductAssignmentReadRepository
{
  use Repository;

  /**
   * @param null $conditions
   * @param array $params
   * @return iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  public function getAssignments($conditions = null, $params = []): iterable
  {
    return iterator_to_array($this->fetchAssignments($conditions, $params));
  }

  /**
   * @param null $conditions
   * @param array $params
   * @return \Traversable
   * @throws \CException
   * @throws \ReflectionException
   */
  private function fetchAssignments($conditions = null, $params = []): iterable
  {
    $find = $this->find('{{product_assignment}} as assignment', $conditions, $params)
      ->leftJoin('{{product_partition}} as partition', 'assignment.partition_id = partition.id')
      ->leftJoin('{{product_category}} as category', 'assignment.category_id = category.id')
      ->leftJoin('{{product_collection}} as collection', 'assignment.collection_id = collection.id')
      ->select([
        'partition.id as partition_id',
        'partition.position as partition_position',
        'partition.url as partition_url',
        'partition.name as partition_name',
        //'partition.market_category as partition_market_category',
        'partition.visible as partition_visible',

        'category.id as category_id',
        'category.position as category_position',
        'category.url as category_url',
        'category.name as category_name',
        'category.country as category_country',
        'category.visible as category_visible',

        'collection.id as collection_id',
        'collection.position as collection_position',
        'collection.url as collection_url',
        'collection.name as collection_name',
        'collection.visible as collection_visible',

        'assignment.product_id as product_id',
      ]);

    foreach ($find->query() as $row) {

      $partition = empty($row['partition_id']) ? null : $this->hydrate(Partition::class, [
        'id' => (int) $row['partition_id'],
        'url' => $row['partition_url'],
        'name' => $row['partition_name'],
        //'marketCategory' => $row['partition_market_category'],
        'position' => (int) $row['partition_position'],
        'visible' => (bool) $row['partition_visible'],
      ]);

      $category = empty($row['category_id']) ? null : $this->hydrate(Category::class, [
        'id' => (int) $row['category_id'],
        'position' => (int) $row['category_position'],
        'url' => $row['category_url'],
        'name' => $row['category_name'],
        'country' => $row['category_country'],
        'visible' => (bool) $row['category_visible'],
      ]);

      $collection = empty($row['collection_id']) ? null : $this->hydrate(Collection::class, [
        'id' => (int) $row['collection_id'],
        'url' => $row['collection_url'],
        'name' => $row['collection_name'],
        'position' => (int) $row['collection_position'],
        'visible' => (bool) $row['collection_visible'],
      ]);

      $entity = $this->hydrate(Assignments::class, [
        'productId' => (int) $row['product_id'],
        'partition' => $partition,
        'category' => $category,
        'collection' => $collection,
      ]);

      yield (int)$row['product_id'] => $entity;
    }
  }
}