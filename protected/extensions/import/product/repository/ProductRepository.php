<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\product\repository;

use argilla\catalog\dto\Currency;
use argilla\catalog\dto\Dictionary;
use argilla\catalog\dto\Product;
use argilla\import\component\IRepository;
use samdark\hydrator\Hydrator;
use Iterator;
use Yii, ManyRecordInserter, DaoCommon, Arr;

Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('frontend.share.components.dao.DaoCommon');
Yii::import('frontend.share.helpers.Arr');

class ProductRepository implements IRepository
{
  /**
   * @var \DaoProduct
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
      'price_raw' => 'priceRaw',
      'currency_id' => 'currencyId',
      'articul' => 'articul',
      'notice' => 'notice',
      'content' => 'content',
      'visible' => 'visible',
      'dump' => 'dump',
      'alt_name' => 'nameAlternative',
      'unit' => 'unit',
      'width' => 'width',
      'width_unit' => 'widthUnit',
      'rapport' => 'rapport',
      'rapport_unit' => 'rapportUnit',
      'length' => 'length',
      'length_unit' => 'lengthUnit',
    ];
    
    $this->dao = new \DaoProduct();
    $this->hydrator = new Hydrator($this->map);
  }
  
  /**
   * @param $indexField
   * @param $values
   *
   * @return Product[]
   */
  public function getProducts($indexField, $values)
  {
    $field = array_search($indexField, $this->map);

    $attributes = [];
    if( !empty($values) )
      $attributes = [$field => $values];

    $productsData = $this->dao->getProductsByAttributes($attributes);
    
    $products = [];
    foreach($productsData as $datum)
    {
      $products[$datum[$field]] = $this->createProductByData($datum);
    }
    
    return $products;
  }

  public function getAllUrls()
  {
    $criteria = new \CDbCriteria();
    $criteria->select = 'url';
    return $this->dao->getProductsByCriteria($criteria);
  }
  
  /**
   * @param $products
   */
  public function insertPart(Iterator $products)
  {
    $insertor = $this->dao->createInsertor();
    $productData = $this->extractProductsData($products);
    $insertor->setAttributesList($productData);
    
    $insertor->save(true);
  }
  
  public function updatePart(Iterator $products)
  {
    foreach($this->extractProductsData($products) as $product)
    {
      $this->dao->updateProduct($product, $product['id']);
    }
  }
  
  /**
   * @param Product $product
   * @param bool $withNull
   *
   * @return array
   */
  public function extractDataByProduct(Product $product, $withNull = false)
  {
    $data = $withNull ? $this->hydrator->extract($product) : array_filter($this->hydrator->extract($product), function ($value) {
      return !is_null($value);
    });
    
    return $data;
  }
  
  /**
   * @param $data
   *
   * @return Product
   */
  public function createProductByData($data)
  {
    return $this->hydrator->hydrate($data, Product::class);
  }
  
  /**
   * @param $products
   *
   * @return array
   */
  private function extractProductsData($products)
  {
    $productData = [];
    foreach($products as $product)
    {
      $data = $this->extractDataByProduct($product);
      $this->setDictionaryValues($data);
      $productData[] = $data;
    }
    
    return $productData;
  }
  
  private function setDictionaryValues(&$data)
  {
    foreach($data as $attribute => &$datum)
    {
      if( $datum instanceof Dictionary || $datum instanceof Currency )
      {
        $datum = $datum->id;
      }
    }
  }
}