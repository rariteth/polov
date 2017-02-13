<?php
namespace argilla\sitemap\collection;


class ProductSectionCategory extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $filter = function($row) {
      if(empty($row['partition_url']) || empty($row['section_url']) || empty($row['category_url']))
        return false;
      if((int)$row['product_dump'] !== 1 || (int)$row['product_visible'] !== 1)
        return false;
      return true;
    };

    $this->assignments = array_filter($this->assignments, $filter);
    $tree = \Arr::index($this->assignments, 'category_url', ['partition_url', 'section_url']);

    foreach($tree as $partition => $sections)
    {
      foreach($sections as $section => $categories)
      {
        foreach($categories as $category => $item)
        {
          yield $this->getItem(['partition' => $partition, 'section' => $section, 'category' => $category]);
        }
      }
    }
  }
}