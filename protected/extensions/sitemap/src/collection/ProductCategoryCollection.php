<?php
namespace argilla\sitemap\collection;

class ProductCategoryCollection extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['category_url']) || empty($row['collection_url']))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'collection_url', ['partition_url', 'category_url']);

    foreach($tree as $partition => $categories)
    {
      foreach( $categories as $category => $collections )
      {
        foreach($collections as $collection => $_)
        {
          yield $this->getItem(['partition' => $partition, 'category' => $category, 'collection' => $collection]);
        }
      }
    }
  }
}