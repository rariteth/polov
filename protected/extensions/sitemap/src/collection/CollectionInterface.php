<?php
namespace argilla\sitemap\collection;

use argilla\sitemap\entity\LocationInterface;

interface CollectionInterface
{
  /** @return LocationInterface[] */
  public function getItems();
}