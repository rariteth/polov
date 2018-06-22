<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\repository;

use argilla\catalog\dto\Product;
use samdark\hydrator\Hydrator;

use \Yii, \ManyRecordInserter, \DaoCommon, \Arr;

Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('frontend.share.components.dao.DaoCommon');
Yii::import('frontend.share.helpers.Arr');

class ProductRepository
{
  /**
   * @var DaoCommon
   */
  private $dao;

  /**
   * @var Hydrator
   */
  private $hydrator;

  protected $map;

  public function __construct()
  {
    $this->map = [
      'id' => 'id',
      'sync_id' => 'syncId',
      'url' => 'url',
      'name' => 'name',
      'price' => 'price',
      'currency_id' => 'currencyId',
      'articul' => 'articul',
      'notice' => 'notice',
      'content' => 'content',
      'visible' => 'visible',
      'dump' => 'dump',
      'alt_name' => 'nameAlternative',
      'unit' => 'unit'
    ];

    $this->dao = new DaoCommon('{{product}}');
    $this->hydrator = new Hydrator($this->map);
  }

  /**
   * @param $indexField
   * @param $values
   *
   * @return array
   */
  public function getProducts($indexField, $values)
  {
    $field = array_search($indexField, $this->map);
    $productsData = $this->dao->getAll([$field => $values]);

    $products = [];
    foreach($productsData as $datum)
    {
      $products[$datum[$field]] = $this->createProductByData($datum);
    }

    return $products;
  }

  /**
   * @param Product[] $products
   */
  public function insertProducts(array $products)
  {
    $insertor = $this->dao->createInsertor();
    $productData = $this->extractProductsData($products);
    $insertor->setAttributesList($productData);

    $insertor->save(true);
  }

  public function updateProducts(array $products)
  {
    $insertor = $this->dao->createInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $productData = $this->extractProductsData($products);
    $insertor->setAttributesList($productData);

    $insertor->save(true);
  }

  /**
   * @param Product $product
   * @param bool $withNull
   *
   * @return array
   */
  public function extractDataByProduct(Product $product, $withNull = false)
  {
    $data = $withNull ? $this->hydrator->extract($product) : array_filter($this->hydrator->extract($product), function ($value){
      return !is_null($value);
    });

    return $data;
  }

  public function createProductByData($data)
  {
    return $this->hydrator->hydrate($data, Product::class);
  }

  /**
   * @param Product[] $products
   *
   * @return array
   */
  private function extractProductsData(array $products)
  {
    $productData = [];
    foreach($products as $product)
    {
      $data = $this->extractDataByProduct($product);
      if( !empty($data['unit']) )
        $data['unit'] = $data['unit']->id;
      $productData[] = $data;
    }

    return $productData;
  }
}