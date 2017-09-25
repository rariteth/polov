<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class SitemapCommand extends CConsoleCommand
{
  /** @var  string */
  private $host;

  /** @var  string */
  private $sitemapDirectory;

  /** @var \argilla\catalog\repository\ProductRepository */
  private $repository;

  public function actionIndex()
  {
    $sitemap = new \samdark\sitemap\Sitemap($this->sitemapDirectory . '/sitemap.xml');
    foreach($this->repository->findProducts(['where' => ['visible = 1']]) as $product)
    {
      $sitemap->addItem($this->host . $product->url . '/', null, null, 0.8);
    }
    $sitemap->write();

    $index = new \samdark\sitemap\Index($this->sitemapDirectory . '/sitemap_index.xml');
    foreach($sitemap->getSitemapUrls($this->host) as $url)
    {
      $index->addSitemap($url);
    }
    $index->write();
  }

  protected function beforeAction($action, $params)
  {
    Yii::import('frontend.share.helpers.Arr');
    $this->host = 'https://kupimvamvino.ru/';
    $this->sitemapDirectory = realpath(Yii::getPathOfAlias('frontend') . '/../');
    $this->repository = new \argilla\catalog\repository\ProductRepository(Yii::app()->db);
    return parent::beforeAction($action, $params);
  }
}