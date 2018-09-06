<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\services;

use argilla\order\domains\Order;
use argilla\order\domains\Product;

use argilla\order\entity\ProductItem;
use Symfony\Component\Process\Process;
use Yii, DaoProduct, DaoProductImage, DaoAssignment, Arr;

Yii::import('share.components.dao.DaoProduct');
Yii::import('share.components.dao.DaoProductImage');
Yii::import('share.components.dao.DaoAssignment');
Yii::import('share.helpers.Arr');

class FillExtendedProductData
{
  private $productData;

  private $imageData;

  private $assignmentData;

  private $categories;

  private $collections;

  /**
   * @param Order $order
   *
   * @throws \Exception
   */
  public function fillProductDataBySyncId(Order $order)
  {
    $productSyncIdList = $this->getProductSyncIdList($order);
    $this->findOrderData($productSyncIdList);
    $this->fillOrderData($order);
  }

  private function getProductSyncIdList(Order $order)
  {
    return array_filter(array_map(function (Product $product) {
      if( !empty($product->getGuid()) )
        return $product->getGuid();
      return false;
    }, $order->getProducts()));
  }


  /**
   * @param $productSyncIdList
   *
   * @throws \Exception
   */
  private function findOrderData($productSyncIdList)
  {
    $dao = new DaoProduct();
    $this->productData = $dao->getProductsByAttributes(['sync_id' => $productSyncIdList], false, 'sync_id');

    $productIdList = array_map(function(array $product) {
      return $product['id'];
    }, $this->productData);

    $daoProductImage = new DaoProductImage();
    $this->imageData = $daoProductImage->getImagesByAttributes(['parent' => $productIdList, 'type' => 'main'], false, 'parent');

    $daoAssignment = new DaoAssignment();
    $this->assignmentData = Arr::indexBy($daoAssignment->getAssignmentsRawByAttributes(['product_id' => $productIdList]), 'product_id', Arr::REPLACE_INDEX_TYPE);

    $categoryIdList = [];
    $collectionIdList = [];
    foreach($this->assignmentData as $assignmentDatum)
    {
      if( !empty($assignmentDatum['category_id']) )
        $categoryIdList[] = $assignmentDatum['category_id'];

      if( !empty($assignmentDatum['collection_id']) )
        $collectionIdList[] = $assignmentDatum['collection_id'];
    }

    $this->categories = Arr::indexBy($daoAssignment->getStructureElements('{{product_category}}', ['id' => $categoryIdList]), 'id');
    $this->collections = Arr::indexBy($daoAssignment->getStructureElements('{{product_collection}}', ['id' => $collectionIdList]), 'id');
  }

  private function fillOrderData(Order $order)
  {
    foreach($order->getProducts() as $product)
    {
      if( $productData = Arr::get($this->productData, $product->getGuid()) )
      {
        $productData = $this->productData[$product->getGuid()];
        $product->setOwnerId($productData['id']);
        $product->setArticul($productData['articul']);
        $product->setUrl($productData['url']);
        $product->setType('Product');
      }

      if( $imageData = Arr::get($this->imageData, $product->getOwnerId()) )
      {
        if( $image = Arr::get($imageData, 'name') )
        {
          $product->setImage('f/product/'.$image);
        }
      }

      if( $assignmentData = Arr::get($this->assignmentData, $product->getOwnerId()) )
      {
        $product->setPartitionId($assignmentData['partition_id']);
        $this->fillProductItems($product, $assignmentData);
      }
    }
  }

  private function fillProductItems(Product $product, $assignmentData)
  {
    if( $category = Arr::get($this->categories, $assignmentData['category_id']) )
    {
      $item = new ProductItem();
      $item->setName('Фабрика');
      $item->setType('category');
      $item->setValue($category['name']);
      $item->setPk($category['id']);
      $product->items()->addItem($item);
    }

    if( $collection = Arr::get($this->collections, $assignmentData['collection_id']) )
    {
      $item = new ProductItem();
      $item->setName('Каталог');
      $item->setType('collection');
      $item->setValue($collection['name']);
      $item->setPk($collection['id']);
      $product->items()->addItem($item);
    }
  }
}