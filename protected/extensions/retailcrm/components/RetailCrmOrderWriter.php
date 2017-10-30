<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components;

use argilla\order\domains\ProductItem;
use argilla\order\repository\OrderRepository;
use argilla\order\domains\Order;
use argilla\order\domains\Product;

use Yii, DaoOrder, WarningException, EventManager, CEvent, Arr, DaoCommon;

Yii::import('frontend.extensions.exportOrders.data.OrderContainer');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.exception.WarningException');

class RetailCrmOrderWriter
{
  const ORDER_PREFIX = 'order-';

  /**
   * @var DaoOrder
   */
  protected $daoOrder;

  protected $statuses;

  protected $retailCrmStatuses;

  public function __construct()
  {
    $this->daoOrder = new DaoOrder();
    $this->statuses = $this->daoOrder->getOrderStatusesByAttributes([], false, 'sysname');
  }

  public function writeData(array $data)
  {
    $orderId = $this->getSiteOrderId($data);
    $repository = new OrderRepository();

    if( !($order = $repository->getOrderById(($orderId))) )
      throw new WarningException('Не удалось найти заказ с id = '.$data['id']);

    $this->refreshOrderStatus($order, $data);
    $this->refreshOrderItems($order, $data['items']);
    $order->setCustomField('chargeOffScore', $order->getDiscount());
    $order->setSum($data['summ']);

    $oldOrder = $repository->getOrderById($orderId);
    $repository->updateOrder($order);
    $newOrder = $repository->getOrderById($orderId);

    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_UPDATE, new CEvent(null, ['order' => $newOrder, 'oldOrder' => $oldOrder]));
  }

  /**
   * @param mixed $retailCrmStatuses
   */
  public function setRetailCrmStatuses($retailCrmStatuses)
  {
    $this->retailCrmStatuses = $retailCrmStatuses;
  }

  protected function getSiteOrderId($data)
  {
    if( !preg_match('/'.self::ORDER_PREFIX.'(\d+)/', $data['number'], $matches) )
      throw new WarningException('Не изветный id = '.$data['number']);

    return $matches[1];
  }

  protected function refreshOrderItems(Order $order, $items)
  {
    $products = [];
    foreach($items as $item)
    {
      $offer = Arr::get($item, 'offer');
      $product = new Product();
      $product->setName($offer['name']);

      if( isset($offer['externalId']) )
      {
        $product->setOwnerId($offer['externalId']);
      }
      else if( $productId = $this->getPropertyValue('code', $item) )
      {
        $product->setOwnerId($productId);
      }

      $unique = $this->getUniqueProductId($item);

      $product->setPrice($item['initialPrice']);
      $product->setDiscount($item['discountTotal']);
      $product->setCount($item['quantity']);
      $product->setSum(($item['initialPrice'] - $item['discountTotal']) * $item['quantity']);

      if( isset($offer['xmlId']) )
        $product->setGuid($offer['xmlId']);

      if( !empty($item['properties']) )
      {
        foreach($item['properties'] as $property)
        {
          $productProperty = new ProductItem();
          $productProperty->setName($property['name']);
          $productProperty->setValue($property['value']);
          $productProperty->setType($property['code']);
          $product->items()->addItem($productProperty);
        }
      }

      $products[$unique] = $product;
    }

    $this->updateProducts($order, $products);
  }

  protected function getPropertyValue($code, $item)
  {
    if( !empty($item['properties']) )
    {
      foreach($item['properties'] as $property)
      {
        if( $property['code'] == $code )
        {
          return $property['value'];
        }
      }
    }

    return null;
  }

  /**
   * @param Order $order
   * @param Product[] $products
   */
  protected function updateProducts(Order $order, $products)
  {
    $newProduct = [];

    foreach($order->getProducts() as $product)
    {
      if( $orderProductId = $product->getId() )
      {
        $productId = 'orderProductId'.$orderProductId;
        $productData = Arr::get($products, $productId);
      }
      if( empty($productData) )
      {
        $productId = 'productId'.$product->getOwnerId();
        $productData = Arr::get($products, $productId);
      }

      /**
       * @var $product Product
       */
      if( isset($productData) )
      {
        $product->setName($productData->getName());
        $product->setPrice($productData->getPrice());
        $product->setCount($productData->getCount());
        $product->setSum($productData->getSum());
        $product->setDiscount($productData->getDiscount());

        $newProduct[] = $product;

        unset($products[$productId]);
      }
    }

    if( !empty($products) )
    {
      foreach($products as $product)
      {
        $newProduct[] = $product;
      }
    }

    $order->setProducts($newProduct);
  }

  protected function refreshOrderStatus(Order $order, $data)
  {
    $currentStatusData = Arr::get($this->retailCrmStatuses, $data['status']);

    $dao = new DaoCommon('{{retailcrm_status}}');
    if( $compliance = $dao->getOne(['code' => $currentStatusData['group']]) )
    {
      $order->getStatus()->setId($compliance['order_status_id']);
    }
  }

  protected function getUniqueProductId($item)
  {
    if( $orderProductId = $this->getPropertyValue('orderProductId', $item) )
    {
      $unique = 'orderProductId'.$orderProductId;
    }
    else if( !empty($item['offer']['externalId']) )
    {
      $unique = 'productId'.$item['offer']['externalId'];
    }
    else if( $productId = $this->getPropertyValue('code', $item) )
    {
      $unique = 'productId'.$productId;
    }

    return $unique;
  }
}