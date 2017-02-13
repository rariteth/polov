<?php
namespace argilla\sitemap\collection;

class ProductPartition extends AbstractCollection
{
  protected $assignments = [];

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']))
        return false;
      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'section_url', ['partition_url']);
    foreach($tree as $partition => $sections)
    {
      yield $this->getItem(['partition' => $partition]);
    }
  }
}