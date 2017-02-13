<?php

namespace argilla\sitemap\collection;

class Product extends AbstractCollection
{
  protected $assignments;

  public function getItems()
  {
    $tree = \Arr::index($this->assignments, 'product_id', ['partition_url', 'product_url']);
    foreach($tree as $partition => $products)
    {
      foreach($products as $product => $_)
      {
        yield $this->getItem(['partition' => $partition, 'url' => $product]);
      }
    }
  }
}