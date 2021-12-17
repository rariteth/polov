<?php

namespace argilla\sitemap;

use samdark\sitemap\Index;
use samdark\sitemap\Sitemap;

/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 26.07.18
 * Time: 14:24
 */
class Builder
{
  private $baseUrl;
  
  private $filePath;
  
  private $indexPath;
  
  private $dataProvider;
  
  public function __construct(DataProvider $urlDataProvider, string $baseUrl, string $filePath, string $indexPath)
  {
    $this->dataProvider = $urlDataProvider;
    $this->baseUrl = $baseUrl;
    $this->filePath = $filePath;
    $this->indexPath = $indexPath;
  }
  
  public function exec()
  {
    $sitemap = new SitemapGenerator($this->filePath);
    $index = new Index($this->indexPath);
    
    foreach($this->dataProvider->getData() as $url)
      if( $url )
        $sitemap->addItem($url->location, $url->lastModified, $url->changeFrequency, $url->priority);
    
    $sitemap->write();
    
    $sitemapFiles = $sitemap->getSitemapUrls($this->baseUrl);
    foreach($sitemapFiles as $sitemapFile)
      $index->addSitemap($sitemapFile);
    
    $index->write();
  }
}