<?php

namespace argilla\modules\poscredit;


use argilla\order\entity\Order;
use argilla\order\entity\Product;
use Yii;

class PosCredit
{
  public function pay(Order $order)
  {
    $this->getInitialization();

    $jsonOrderData = $this->createOrderJsonData($order);
    Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish(\GlobalConfig::instance()->rootPath.'/protected/modules/poscredit/assects/poscredit-order.js'));
    Yii::app()->clientScript->registerScript(__CLASS__."#REGISTER_ORDER",
      "poscreditOrder = $jsonOrderData;",
      \CClientScript::POS_HEAD
    );

    $this->runPaymentOnLoad();
  }

  public function calc(\ProductOffer $offer)
  {
    $this->getInitialization();

    $jsonOrderData = $this->createCalculatorJsonData($offer);

    Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish(\GlobalConfig::instance()->rootPath.'/protected/modules/poscredit/assects/poscredit-calc.js'));
    Yii::app()->clientScript->registerScript(__CLASS__,
      "poscreditProductList = $jsonOrderData;",
      \CClientScript::POS_HEAD
    );
  }

  private function getInitialization()
  {
    Yii::app()->clientScript->registerScriptFile('https://api.b2pos.ru/shop/connect.js', \CClientScript::POS_HEAD);

    $poscreditId = env('POSCREDIT_ID');

    Yii::app()->clientScript->registerScript(__CLASS__."#INIT",
      "poscreditId = '$poscreditId';",
      \CClientScript::POS_HEAD
    );
  }

  /**
   * @link https://api.b2pos.ru/shop/manual/
   *
   * @param Order $order
   *
   * @return false|string
   */
  private function createOrderJsonData(Order $order)
  {
    $products = array_map(function (Product $product) {
      return [
        'id' => $product->getOwnerId(),
        'name' => $product->getName(),
        //'category' => '',
        'price' => $product->getSumWithDiscount(),
        'count' => $product->getCount()
      ];
    }, $order->getProducts());

    $orderData = [
      'order' => $order->getId(),
      'products' => $products,
      'phone' => \ViewHelper::getClearPhone($order->getBuyer()->getPhone(), ''),
      //'email' => '',
      //'tradeID' => '91446'
    ];

    return json_encode($orderData);
  }

  private function createCalculatorJsonData(\ProductOffer $offer)
  {
    $data = [
      'id' => $offer->id,
      'name' => $offer->getName(),
      //'category' => '',
      'price' => $offer->getPriceWithDiscount(),
      'count' => 1
    ];

    return json_encode([$data]);
  }

  private function runPaymentOnLoad()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'#RUN_PAYMENT_ONLOAD',
      "document.addEventListener('DOMContentLoaded', function() {
      window.poscreditOpenForm();
    });",
      \CClientScript::POS_HEAD
    );
  }
}