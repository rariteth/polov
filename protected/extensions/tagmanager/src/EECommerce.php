<?php

namespace argilla\ext\tagmanager;

use argilla\collection\components\FCollection;

class EECommerce
{
  public function json($method, $params = [])
  {
    if (!method_exists($this, $method)) {
      throw new \InvalidArgumentException($method . ' метод не поддерживается');
    }
    return \CHtml::encode(json_encode(call_user_func_array([$this, $method], $params)));
  }

  public function impression(\Product $product, $list)
  {
    $eCommerceProduct = $this->getEECommerceProduct($product);
    $eCommerceProduct->list = $list;
    return $eCommerceProduct;
  }

  public function click(\Product $product, $list)
  {
    $data = [
      'actionField' => [
        'list' => $list,
      ],
      'products' => [
        $this->getEECommerceProduct($product),
      ],
    ];
    return $data;
  }

  public function detail(\Product $product)
  {
    $data = [
      'actionField' => [
        'list' => $product->section->name,
      ],
      'products' => [
        $this->getEECommerceProduct($product),
      ],
    ];
    return $data;
  }

  public function add(\Product $product, $list)
  {
    return [
      'actionField' => [
        'list' => $list,
      ],
      'products' => [
        $this->getEECommerceProduct($product)
      ],
    ];
  }

  public function remove(\Product $product)
  {
    return [
      'products' => [
        $this->getEECommerceProduct($product),
      ],
    ];
  }

  public function checkout($collection, $step)
  {
    $data = [
      'actionField' => [
        'step' => $step
      ],
      'products' => $collection instanceof FCollection ? $this->getEECommerceProductsFromFCollection($collection) : []
    ];
    return $data;
  }

  public function purchase(\Order $order)
  {
    $data = [
      'actionField' => [
        'id' => $order->id,
        'revenue' => $order->getTotalSum(),
      ],
      'products' => $this->getEECommerceProductsFromOrder($order),
    ];
    return $data;
  }

  public function getEEcommerceProductsFromFCollection(FCollection $collection)
  {
    $products = [];
    foreach ($collection as $item) {
      $products[] = $this->getEECommerceProduct($item);
    }
    return $products;
  }

  public function getEECommerceProductsFromOrder(\Order $order)
  {
    $products = [];
    foreach ($order->products as $product) {
      $products[] = $this->getEECommerceProduct($product->history->product);
    }
    return $products;
  }

  protected function getEECommerceProduct(\Product $product)
  {
    return EECommerceProduct::create([
      'name' => $product->name,
      'id' => (int)$product->id,
      'price' => (int)$product->getPrice(),
      'brand' => !empty($product->category) ? $product->category->name : '',
      'category' => $product->section->name,
    ]);
  }
}