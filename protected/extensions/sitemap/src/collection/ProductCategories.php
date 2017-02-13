<?php
namespace argilla\sitemap\collection;

class ProductCategories extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['category_url']))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'category_url', ['partition_url']);

    foreach($tree as $partition => $categories)
    {
      yield $this->getItem(['partition' => $partition]);
    }
  }
}