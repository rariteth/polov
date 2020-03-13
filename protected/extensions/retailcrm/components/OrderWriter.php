<?php
namespace argilla\ext\retailCrm\components;

use argilla\order\entity\Buyer;
use argilla\order\entity\Order;
use argilla\order\entity\Product;
use argilla\order\entity\Status;
use Yii, DaoCommon;

Yii::import('share.helpers.Arr');
Yii::import('share.helpers.PriceHelper');
Yii::import('ext.promoCode.models.PromoCode');
Yii::import('share.components.dao.DaoOffer');
Yii::import('share.components.dao.DaoCommon');

class OrderWriter
{
  protected $deliverList;

  protected $paymentList;

  public function create(array $data)
  {
    $order = new Order();
    $order->setRetailCrmId($data['id']);
    $order->setType(Order::TYPE_RETAIL);
    $order->setCreatedAt(\DateTime::createFromFormat('Y-m-d H:i:s', $data['createdAt']));
    $order->setProducts($this->createProductList($data['items']));
    $this->setOrderUpdateData($order, $data);
    $this->setPayment($order, $data);

    return $order;
  }

  public function update(Order $order, array $data)
  {
    $this->mergeProducts($order, $this->createProductList($data['items']));
    $this->setOrderUpdateData($order, $data);

    return $order;
  }

  protected function setBayer(Buyer $buyer, array $data)
  {
    $buyer->setName($data['firstName']);

    if( isset($data['phone']) )
      $buyer->setPhone($data['phone']);

    if( isset($data['email']) )
      $buyer->setEmail($data['email']);
  }

  protected function setStatus(Status $status, array $data)
  {
    switch($data['status'])
    {
      case 'new':
        $status->setId(1);
        $status->setName('Новый');
        break;

      case 'cancel-other':
        $status->setId(Status::ORDER_STATUS_CANCEL);
        $status->setName('Отменен');
        break;

      case 'complete':
        $status->setId(Status::ORDER_STATUS_COMPLETE);
        $status->setName('Выполнен');
        break;

      default:
        $status->setId(1);
        $status->setName('Новый');
    }
  }

  protected function setDelivery(Order $order, array $data)
  {
    if( !isset($data['delivery']) )
      return;

    if( empty($data['delivery']['code']) )
      return;

    if( isset($data['delivery']['address']) )
      $order->getDelivery()->setAddress($this->extractAddress($data['delivery']['address']));

    $deliveryList = $this->getDeliveryTypeList();
    $deliveryCode = $data['delivery']['code'];
    $delivery = array_filter($deliveryList, function ($item) use ($deliveryCode) {
      return $item['retailcrm_code'] == $deliveryCode;
    });

    if( !$delivery )
      return;

    $delivery = reset($delivery);
    $order->getDelivery()->setTypeId($delivery['id']);
    $order->getDelivery()->setName($delivery['name']);
    $order->getDelivery()->setSum($data['delivery']['cost']);
  }

  protected function setPayment(Order $order, array $data)
  {
    if( !isset($data['payments']) )
      return;

    $paymentList = $this->getPaymentTypeList();
    if( !($paymentData = reset($data['payments'])) )
      return;

    $paymentCode = $paymentData['type'];
    $payment = array_filter($paymentList, function ($item) use ($paymentCode) {
      return $item['retailcrm_code'] == $paymentCode;
    });

    if( !$payment )
      return;

    $payment = reset($payment);
    $order->getPayment()->setTypeId($payment['id']);
    $order->getPayment()->setName($payment['name']);
  }

  protected function getDeliveryTypeList()
  {
    if( is_null($this->deliverList) )
    {
      $dao = new DaoCommon('{{order_delivery_type}}');
      $this->deliverList = $dao->getAll();
    }

    return $this->deliverList;
  }

  protected function getPaymentTypeList()
  {
    if( is_null($this->paymentList) )
    {
      $dao = new DaoCommon('{{order_payment_type}}');
      $this->paymentList = $dao->getAll();
    }

    return $this->paymentList;
  }

  protected function extractAddress($dataAddress)
  {
    $address = [];
    if( !empty($dataAddress['region']) )
      $address[] = $dataAddress['region'];
    if( !empty($dataAddress['city']) )
    {
      $city = '';
      if( !empty($dataAddress['cityType']) )
        $city = $dataAddress['cityType'].' ';
      $city .= $dataAddress['city'];
      $address[] = $city;
    }
    if( !empty($dataAddress['text']) )
      $address[] = $dataAddress['text'];

    return !empty($address) ? implode(', ', $address) : '';
  }

  protected function setOrderUpdateData(Order $order, array $data)
  {
    $this->setStatus($order->getStatus(), $data);

    $order->setSum($data['totalSumm']);

    if( isset($data['customerComment']) )
      $order->setComment($data['customerComment']);


    if( isset($data['managerComment']) )
      $order->setManagerComment($data['managerComment']);


    $this->setBayer($order->getBuyer(), $data);

    $this->setDelivery($order, $data);
  }

  protected function createProductList(array $items)
  {
    $productList = [];

    foreach($items as $item)
    {
      $product = new Product();
      $product->setName($item['offer']['displayName']); // или $item['offer']['name']
      $product->setPrice($item['initialPrice'] - $item['discountTotal']);
      // сумма скидки
      $product->setDiscount($item['discountTotal']);
      $product->setCount($item['quantity']);
      $product->setSum($product->getPrice() * $product->getCount());

      if($result = self::extractTypeAndId($item))
      {
        $product->setOwnerId($result['id']);
        $product->setType($result['type'] == 'offer' ? 'ProductOffer' : 'Product');
      }
      //$product->setUrl($element->getUrl());
      //$product->setArticul($element->articul);
      //$product->setGuid($element->getGetExternalId());

      /*      $productModel = $element instanceof \ProductOffer ? $element->product : $element;

            if( isset($productModel->partition) )
              $product->setPartitionId($productModel->partition->id);
            $product->setProductId($productModel->id);*/

      /*      $image = $element->getImage();
            $product->setImage($image ? $image->pre : '');

            $this->setItems($product, $element->collectionItems);
            $this->setItems($product, $element->innerCollectionItems());*/

      //$order->addProduct($product);
      $productList[] = $product;
    }

    return $productList;
  }

  /**
   * @param Order $order
   * @param Product[] $products
   */
  protected function mergeProducts(Order $order, $products)
  {
    $newProductList = [];

    foreach($products as $newProduct)
    {
      $isNew = true;

      foreach($order->getProducts() as $oldProduct)
      {
        if( $oldProduct->getType() == $newProduct->getType() && $oldProduct->getOwnerId() == $newProduct->getOwnerId()  )
        {
          $newProductList[] = $this->updateProductData($oldProduct, $newProduct);
          $isNew = false;
        }
      }

      if( $isNew )
        $newProductList[] = $newProduct;
    }

    /*    foreach($order->getProducts() as $product)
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


          if( isset($productData) )
          {
            $product->setName($productData->getName());
            $product->setPrice($productData->getPrice());
            $product->setCount($productData->getCount());
            $product->setSum($productData->getSum());
            $product->setDiscount($productData->getDiscount());

            $newProductList[] = $product;

            unset($products[$productId]);
          }
        }

        if( !empty($products) )
        {
          foreach($products as $product)
          {
            $newProductList[] = $product;
          }
        }*/

    $order->setProducts($newProductList);
  }

  private function updateProductData(Product $oldProduct, Product $newProduct)
  {
    $oldProduct->setName($newProduct->getName());
    $oldProduct->setPrice($newProduct->getPrice());
    $oldProduct->setCount($newProduct->getCount());
    $oldProduct->setSum($newProduct->getSum());
    $oldProduct->setDiscount($newProduct->getDiscount());

    return $oldProduct;
  }

  static function extractTypeAndId($item)
  {
    if( strlen($item['offer']['externalId']) >= 10 )
    {
      return ['type' => 'offer', 'id' => $item['offer']['externalId']];
    }
    else
    {
      return ['type' => 'product', 'id' => $item['offer']['externalId']];
    }
  }
}