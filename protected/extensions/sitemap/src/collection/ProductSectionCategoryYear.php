<?php

namespace argilla\sitemap\collection;

class ProductSectionCategoryYear extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['section_url']) || empty($row['category_url'] || empty($row['year_url'])))
        return false;

      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'year_url', ['partition_url', 'section_url', 'category_url']);

    foreach($tree as $partition => $sections)
    {
      foreach($sections as $section => $categories)
      {
        foreach($categories as $category => $years)
        {
          foreach($years as $year => $_)
          {
            yield $this->getItem(['partition' => $partition, 'section' => $section, 'category' => $category, 'year' => $year]);
          }
        }
      }
    }
  }
}