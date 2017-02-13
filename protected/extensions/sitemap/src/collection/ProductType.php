<?php
namespace argilla\sitemap\collection;

class ProductType extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['type_url']))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'type_url', ['partition_url']);

    foreach($tree as $partition => $types)
    {
      foreach($types as $type => $_)
      {
        yield $this->getItem(['partition' => $partition, 'type' => $type]);
      }
    }
  }

}