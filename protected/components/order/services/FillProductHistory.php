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

use Yii, DaoProduct, DaoProductImage, DaoAssignment, Arr;

Yii::import('share.components.dao.DaoProduct');
Yii::import('share.components.dao.DaoProductImage');
Yii::import('share.components.dao.DaoAssignment');
Yii::import('share.helpers.Arr');

class FillProductHistory
{
  private $productData;

  private $imageData;

  private $assignmentData;

  public function fillProductHistoryBySyncId(Order $order)
  {
    $productSyncIdList = $this->getProductSyncIdList($order);
    $this->findOrderHistoryData($productSyncIdList);
    $this->fillOrderHistoryData($order);
  }

  private function getProductSyncIdList(Order $order)
  {
    return array_filter(array_map(function (Product $product) {
      if( !empty($product->getGuid()) )
        return $product->getGuid();
    }, $order->getProducts()));
  }

  /**
   * @param $productSyncIdList
   *
   * @throws \Exception
   */
  private function findOrderHistoryData($productSyncIdList)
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
  }

  private function fillOrderHistoryData(Order $order)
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
      }
    }
  }
}