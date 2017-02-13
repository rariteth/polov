<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\sitemap;

class YiiSitemapBuilder extends \CComponent
{
  public $charset = 'utf-8';

  /** @var int время жизни кэша */
  public $cacheDuration = 86400;

  public $force = false;

  public $directory;

  public $homeUrl;

  public function init()
  {
    if($this->force || !$this->isFileExist() || $this->isCacheExperied())
    {
      $this->build();
    }
  }

  public function build()
  {
    $builder = new \argilla\sitemap\SitemapBuilder($this->homeUrl, $this->directory, $this->getLocations());
    $builder->build();
  }

  public function render()
  {
    header('Content-Type: application/xml; charset='.$this->charset);
    header('Content-Length: ' . filesize($this->getFilePath()));
    readfile($this->getFilePath());
  }

  /**
   * Проверяет истекло ли время кэширования файла
   * @return bool
   */
  protected function isCacheExperied()
  {
    $modify = time() - filemtime($this->getFilePath());
    return $modify > $this->cacheDuration;
  }

  /**
   * @return bool
   */
  protected function isFileExist()
  {
    return file_exists($this->getFilePath());
  }

  protected function getFilePath()
  {
    return $this->directory . '/sitemap_index.xml';
  }

  private function getLocations()
  {
    $assignments = (new \argilla\sitemap\query\AssignmentQuery())->getAssignments();
    return [
      new \argilla\sitemap\collection\Info('info/index'),
      new \argilla\sitemap\collection\ProductCategories('product/categories', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductCategory('product/category', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductTag('product/tag'),
      new \argilla\sitemap\collection\ProductAction('product/action'),
      new \argilla\sitemap\collection\ProductIcon('product/icon'),
      new \argilla\sitemap\collection\ProductPartition('product/partition', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductSection('product/section', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductSectionCategory('product/sectionCategory', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductSectionCategoryYear('product/sectionCategoryYear', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductTypeCategory('product/typeCategory', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductTypeYear('product/typeYear', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductType('product/type', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductTypeCollection('product/collection', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\ProductCategoryCollection('product/collectionCategory', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\Product('product/one', ['assignments' => $assignments]),
      new \argilla\sitemap\collection\News(null),
      new \argilla\sitemap\collection\StaticLocations(null),
    ];
  }
}