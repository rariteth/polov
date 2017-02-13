<?php
namespace argilla\sitemap\collection;

class StaticLocations extends AbstractCollection
{
  private $paths = [
    'index/index',
    'contact/index',
    'product/vip',
    'product/selection',
  ];

  public function getItems()
  {
    foreach($this->paths as $route)
      yield $this->getItem([], $route);
  }
}