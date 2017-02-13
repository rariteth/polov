<?php

namespace argilla\sitemap\collection;

class ProductCategory extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['category_url']))
        return false;

      return true;
    };
    $assignments = &$this->assignments;

    $assignments = array_filter($assignments, $filter);
    $tree = \Arr::index($assignments, 'category_url', ['partition_url']);
    foreach($tree as $partition => $categories)
    {
      foreach($categories as $category => $_)
      {
        yield $this->getItem(['partition' => $partition, 'category' => $category]);
      }
    }
  }
}