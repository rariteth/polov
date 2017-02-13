<?php
namespace argilla\sitemap\collection;

class ProductTypeCategoryYear extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['type_url']) || empty($row['category_url'] || empty($row['year_url'])))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'year_url', ['partition_url', 'type_url', 'category_url']);

    foreach($tree as $partition => $types)
    {
      foreach($types as $type => $categories)
      {
        foreach($categories as $category => $years)
        {
          foreach($years as $year => $_)
          {
            yield $this->getItem(['partition' => $partition, 'type' => $type, 'category' => $category, 'year' => $year]);
          }
        }
      }
    }
  }
}