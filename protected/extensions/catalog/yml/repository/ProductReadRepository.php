<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 16:09)
 */

namespace argilla\catalog\yml\repository;


use argilla\catalog\yml\entity\Price;
use argilla\catalog\yml\entity\Product;
use CDataProviderIterator;
use CDbConnection;
use CSqlDataProvider;

class ProductReadRepository
{
  use Repository
  {
    Repository::__construct as private init;
  }
  
  /** @var int */
  private $iterationSize;
  
  /** @var ProductAssignmentReadRepository */
  private $assignmentReadRepository;
  
  /** @var ProductImageReadRepository */
  private $imageReadRepository;
  
  /** @var ProductParamReadRepository */
  private $paramReadRepository;
  
  /** @var ProductRecommendReadRepository */
  private $recomendRepository;
  
  public function __construct(
    CDbConnection $dbConnection,
    ProductAssignmentReadRepository $assignmentReadRepository,
    ProductImageReadRepository $imageReadRepository,
    ProductRecommendReadRepository $recommendReadRepository,
    ProductParamReadRepository $paramReadRepository,
    int $iterationSize = 500
  )
  {
    $this->init($dbConnection);
    $this->iterationSize = $iterationSize;
    $this->assignmentReadRepository = $assignmentReadRepository;
    $this->imageReadRepository = $imageReadRepository;
    $this->paramReadRepository = $paramReadRepository;
    $this->recomendRepository = $recommendReadRepository;
  }
  
  /**
   * @param null $conditions
   * @param array $params
   *
   * @return Product[] | iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  public function getProducts($conditions = null, $params = []): iterable
  {
    return $this->fetchProducts($conditions, $params);
  }
  
  public function getSetParamIds($ids)
  {
    $this->paramReadRepository->paramIds = $ids;
  }
  
  /**
   * @param null $conditions
   * @param array $params
   *
   * @return iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  private function fetchProducts($conditions = null, $params = []): iterable
  {
    $find = $this->command()
      ->from('{{product}} as product')
      ->leftJoin('{{product_offer}} as offer', 'product.id = offer.product_id')
      ->leftJoin('{{product_assignment}} as assignment', 'product.id = assignment.product_id')
      ->leftJoin('{{product_partition}} as partition', 'assignment.partition_id = partition.id')
      ->leftJoin('{{product_category}} as category', 'assignment.category_id = category.id')
      ->leftJoin('{{product_collection}} as collection', 'assignment.collection_id = collection.id')
      ->where($conditions, $params);
    
    $count = clone $find;
    
    $find->selectDistinct('product.*, offer.availability_count as count');
    
    $dataProvider = new CSqlDataProvider($find, [
      'totalItemCount' => $count->select('COUNT(DISTINCT product.id)')->queryScalar(),
      'pagination' => [
        'pageSize' => $this->iterationSize,
      ],
    ]);
    
    $currentPage = null;
    
    $iterator = new CDataProviderIterator($dataProvider, $this->iterationSize);
    foreach($iterator as $row)
    {
      if( $iterator->dataProvider->pagination->currentPage !== $currentPage )
      {
        $currentPage = $iterator->dataProvider->pagination->currentPage;
        $keys = $iterator->dataProvider->getKeys(true);
        
        $assignments = $this->assignmentReadRepository->getAssignments(['in', 'assignment.product_id', $keys]);
        $images = $this->imageReadRepository->getImages(['in', 'img.parent', $keys]);
        $recommends = $this->recomendRepository->getRecommendByProductIdArray($keys);
        $params = $this->paramReadRepository->getParams( 'param.product_id in('.implode(', ', $keys).')');
      }
      
      $id = (int)$row['id'];
      
      $entity = $this->hydrate(Product::class, [
        'id' => $id,
        'syncId' => $row['sync_id'],
        'articul' => $row['articul'],
        'url' => $row['url'],
        'name' => $row['name'],
        'nameAlternative' => $row['alt_name'],
        'notice' => $row['notice'],
        'content' => $row['content'],
        'position' => $row['position'],
        'visible' => (bool)$row['visible'],
        'dump' => (int)$row['dump'],
        'value_in_pack' => (float)$row['value_in_pack'],
        'weight' => (float)$row['weight'],
        'dimensions' => $row['dimensions'],
        'count' => $row['count'],
        'price' => $this->hydrate(Price::class, [
          'amount' => $row['price'],
          //'currency' => $currencies[$row['currency_id']],
        ]),
        'priceOld' => $this->hydrate(Price::class, [
          'amount' => $row['price_old'],
          //'currency' => $currencies[$row['currency_id']],
        ]),
        
        'assignments' => $assignments[$id] ?? null,
        'images' => $images[$id] ?? null,
        'recommends' => $recommends[$id] ?? [],
        'params' => $params[$id] ?? [],
      ]);
      yield $entity;
    }
  }
  
}