<?php
namespace argilla\sitemap\collection;

class ProductSection extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['section_url']))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'category_url', ['partition_url', 'section_url']);

    foreach($tree as $partition => $sections)
    {
      foreach($sections as $section => $categories)
      {
        yield $this->getItem(['partition' => $partition, 'section' => $section]);
      }
    }
  }
}