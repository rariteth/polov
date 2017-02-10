<?php
namespace argilla\sitemap\collection;

class ProductTypeCategory extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['type_url']) || empty($row['category_url']))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'category_url', ['partition_url', 'type_url']);

    foreach($tree as $partition => $types)
    {
      foreach($types as $type => $categories)
      {
        foreach($categories as $category => $_)
        {
          yield $this->getItem(['partition' => $partition, 'type' => $type, 'category' => $category]);
        }
      }
    }
  }

}