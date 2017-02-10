<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\sitemap;

use argilla\sitemap\entity\LocationInterface;
use argilla\sitemap\collection\CollectionInterface;
use samdark\sitemap\Sitemap;
use samdark\sitemap\Index;
use DomainException;

class SitemapBuilder
{
  /** @var  string */
  private $directory;

  /** @var  string */
  private $homeUrl;

  /** @var string */
  private $name = 'sitemap.xml';

  /** @var  string */
  private $index = 'sitemap_index.xml';

  /** @var CollectionInterface[] */
  private $collections = [];

  public function __construct($homeUrl, $directory, array $collections = [])
  {
    $this->homeUrl = $homeUrl;

    if(!is_writeable($directory))
      throw new DomainException("$directory не доступна для записи");

    $this->directory = $directory;

    foreach($collections as $collection)
      $this->addCollection($collection);
  }

  public function addCollection(CollectionInterface $collection)
  {
    $this->collections[] = $collection;
  }

  public function build()
  {
    $sitemap = new Sitemap(rtrim($this->directory, '/') .'/'. $this->name);

    foreach($this->collections as $collection)
    {
      foreach($collection->getItems() as $loc)
      {
        $sitemap->addItem($loc->getLocation(), $loc->getLastModification(), $loc->getChangeFrequency(), $loc->getPriority());
      }
    }
    $sitemap->write();

    $index = new Index(rtrim($this->directory, '/') .'/'. $this->index);
    foreach($sitemap->getSitemapUrls($this->homeUrl) as $url)
      $index->addSitemap($url);
    $index->write();
  }
}