<?php
/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 26.07.18
 * Time: 17:04
 */

namespace argilla\sitemap;

use CDataProviderIterator;
use CSqlDataProvider;
use CUrlManager;
use DateTime;

class DataProvider
{
  private $urlManager;

  /**
   * UrlDataProvider constructor.
   *
   * @param $urlManager
   */
  public function __construct(CUrlManager $urlManager)
  {
    $this->urlManager = $urlManager;
  }

  /**
   * @return iterable
   * @throws \CException
   */
  public function getData(): iterable
  {
    yield $this->url(['index/index'], $this->getDefaultLastModified(), Url::DAILY, 1.0);
    yield $this->url(['contact/index']);

    foreach($this->fetchInfo() as $url)
      yield $url;

    foreach($this->fetchCatalog() as $url)
      yield $url;
  }

  /**
   * @return iterable
   * @throws \CException
   */
  private function fetchInfo(): iterable
  {
    $find = \Yii::app()->db->createCommand()
      ->select('url')
      ->from('{{info}}')
      ->where('visible = 1')
      ->queryColumn();

    foreach($find as $url)
      yield $this->url(['info/index', 'url' => $url]);
  }

  /**
   * @return iterable|Url[]
   * @throws \CException
   */
  private function fetchCatalog(): iterable
  {
    yield $this->url(['product/sale'], null, Url::WEEKLY, 0.9);
    yield $this->url(['product/categories'], null, Url::WEEKLY, 0.9);
    yield $this->url(['product/collections'], null, Url::WEEKLY, 0.9);

    $assignmentsIterator = $this->getAssignmentsIterator();
    $categories = $collections = $products = [];

    foreach($assignmentsIterator as $row)
    {
      if(!\in_array($row['category_url'], $categories, true))
      {
        $categories[] = $row['category_url'];
        $route = [
          'product/category',
          'category' => $row['category_url'],
        ];
        yield $this->url($route, null, Url::WEEKLY, 0.9);
      }

      if(!\in_array($row['collection_url'], $collections, true))
      {
        $collections[] = $row['collection_url'];
        $route = [
          'product/collectionCategory',
          'category' => $row['category_url'],
          'collection' => $row['collection_url']
        ];
        yield $this->url($route, null, Url::WEEKLY, 0.9);
      }

      if(!\in_array($row['product_url'], $products, true))
      {
        $products[] = $row['product_url'];
        $route = [
          'product/one',
          'category' => $row['category_url'],
          'collection' => $row['collection_url'],
          'partition' => $row['partition_url'],
          'url' => $row['product_url'],
        ];
        yield $this->url($route,null,Url::WEEKLY,0.9);
      }
    }
  }

  /**
   * @return iterable
   * @throws \CException
   */
  private function getAssignmentsIterator(): iterable
  {
    static $iterator;

    if( $iterator === null )
    {
      $conditions = 'product.visible = 1';
      $params = [];

      $find = \Yii::app()->db->createCommand()
        ->from('{{product}} as product')
        ->leftJoin('{{product_assignment}} as assignment', 'product.id = assignment.product_id')
        ->leftJoin('{{product_partition}} as partition', 'assignment.partition_id = partition.id')
        ->leftJoin('{{product_category}} as category', 'assignment.category_id = category.id')
        ->leftJoin('{{product_collection}} as collection', 'assignment.collection_id = collection.id')
        ->where($conditions, $params);

      $count = clone  $find;

      $find->selectDistinct('
        product.id as product_id,
        product.url as product_url,
        partition.id as partition_id,
        partition.url as partition_url,
        category.id as category_id,
        category.url as category_url,
        collection.id as collection_id,
        collection.url as collection_url
      ');

      $dataProvider = new CSqlDataProvider($find, [
        'totalItemCount' => $count->select('COUNT(DISTINCT product.id)')->queryScalar(),
        'pagination' => [
          'pageSize' => 500,
        ],
      ]);

      $iterator = new CDataProviderIterator($dataProvider, 500);
    }

    return $iterator;
  }


  private function url(
    array $route,
    ?DateTime $lastModified = null,
    $changeFrequency = Url::MONTHLY,
    $priority = 0.7
  ): Url
  {
    $location = $this->urlManager->createUrl(array_shift($route), $route);

    return new Url(
      $location,
      $lastModified ? $lastModified->format('U') : $this->getDefaultLastModified()->format('U'),
      $changeFrequency,
      $priority
    );
  }

  private function getDefaultLastModified(): DateTime
  {
    $date = (new DateTime())->setTime(12, 0, 0);
    if ($date > new DateTime()) {
      $date->modify('-1 day');
    }
    return $date;
  }
}