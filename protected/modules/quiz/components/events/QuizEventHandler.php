<?php

namespace argilla\modules\quiz\components\events;

use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\ext\retailCrm\components\api\RetailCrmDataManager;
use argilla\modules\quiz\models\QuizForm;
use argilla\order\entity\Order;
use argilla\order\entity\Product;
use League\Event\EventInterface;

class QuizEventHandler extends \League\Event\AbstractListener
{
  public function handle(EventInterface $event, QuizForm $quiz = null)
  {
    $productsData = !empty($quiz->products) ? json_decode($quiz->products, true) : [];

    $order = new Order();
    $order->setId($quiz->id);
    //$order->setExternalId()
    $order->setComment($quiz->result);
    $order->setType('quiz');
    $order->getBuyer()->setName($quiz->name);
    if( !empty($quiz->email) )
      $order->getBuyer()->setEmail($quiz->email);
    if( !empty($quiz->phone) )
      $order->getBuyer()->setPhone($quiz->phone);

    $products = [];
    foreach($productsData as $item)
    {
      $product = new Product();
      $product->setProductId($item['id']);
      $product->setName($item['name']);
      $product->setOwnerId($item['id']);
      //$product->setOwnerId($item['offerId']);
      $products[] = $product;
    }
    $order->setProducts($products);

    $dataManager = new RetailCrmDataManager();
    $dataManager->orderPrefix = 'quiz-';
    $dataManager->orderExternalIdPrefix = 'quiz-';
    $retailCrmApi = new RetailCrmApi();
    $retailCrmApi->setDataManager($dataManager);
    $retailCrmApi->createOrder($order);
  }
}