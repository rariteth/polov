<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\sitemap\query;

class AssignmentQuery
{
  public function getAssignments()
  {
    return \Yii::app()->db->createCommand()
      ->select('
        assignment.partition_id, partition.url as partition_url, partition.visible as partition_visible,
        assignment.section_id, section.url as section_url, section.visible as section_visible,
        assignment.type_id, type.url as type_url, type.visible as type_visible,
        assignment.collection_id, collection.url as collection_url, collection.visible as collection_visible,
        assignment.category_id, category.url as category_url, category.visible as category_visible,
        assignment.year_id, year.url as year_url, year.visible as year_visible,
        product.id as product_id, product.url as product_url, product.dump as product_dump, product.visible as product_visible,
      ')
      ->from('{{product_assignment}} as assignment')
      ->leftJoin('{{product}} as product', 'product.id = assignment.product_id')
      ->leftJoin('{{product_partition}} as partition', 'partition.id = assignment.partition_id')
      ->leftJoin('{{product_section}} as section', 'section.id = assignment.section_id')
      ->leftJoin('{{product_type}} as type', 'type.id = assignment.type_id')
      ->leftJoin('{{product_collection}} as collection', 'collection.id = assignment.collection_id')
      ->leftJoin('{{product_category}} as category', 'category.id = assignment.category_id')
      ->leftJoin('{{product_year}} as year', 'year.id = assignment.year_id')
      ->where("assignment.visible = 1 AND product.visible = 1 AND product.dump = 1")
      ->queryAll();
  }
}