<?php

namespace site\components;

use Product;

class RelatedByExpense
{
  public function hasRelatedInBasket(Product $product)
  {
    return !is_null($this->findCollectionIndex($product)) && $this->hasRelated($product);
  }

  public function hasRelated(Product $product)
  {
    return $this->getRelatedDataProvider($product)->itemCount;
  }

  public function getRelatedProductsByModel(Product $productModel)
  {
    $relatedProductsDataProvider = $this->getRelatedDataProvider($productModel);

    $amountInBasket = $this->findAmount($productModel);

    /** @var Product $product */
    foreach($relatedProductsDataProvider->getData() as $product)
    {
      $amount = $this->calcAmount($productModel, $product, $amountInBasket);
      $product->setPropertyValue('amount', $amount);
    }

    return $relatedProductsDataProvider;
  }

  public function getRelatedProducts($productId): \CDataProvider
  {
    $productModel = Product::model()->visible()->findByPk($productId);

    return $this->getRelatedProductsByModel($productModel);
  }

  protected function getRelatedDataProvider(Product $productModel)
  {
    $relatedProductsDataProvider = $productModel->getRelatedProducts(12);
    $relatedProductsDataProvider->criteria->addCondition('t.expense_on_unit > 0');

    return $relatedProductsDataProvider;
  }

  protected function calcAmount(Product $owner,Product $related, $amountInBasket)
  {
    $ownerAmount = $amountInBasket;
    $ownerAmountInUnit = \PriceHelper::isNotEmpty($owner->value_in_pack) ? floatval($owner->value_in_pack) : 1;
    $ownerArea = $ownerAmount * $ownerAmountInUnit;

    $relatedAmountInUnit = \PriceHelper::isNotEmpty($related->value_in_pack) ? floatval($related->value_in_pack) : 1;
    $relatedArea = $relatedAmountInUnit / floatval($related->expense_on_unit);

    if( $relatedArea >= $ownerArea )
      return 1;

    return ceil($ownerArea / $relatedArea);
  }

  protected function findAmount(Product $product)
  {
    $index = $this->findCollectionIndex($product);
    $amount = \Yii::app()->controller->basket->getCollection()[$index]->collectionAmount;
    return $amount;
  }

  protected function findCollectionIndex(Product $product)
  {
    $mayBeInBasket = $product->getOffers();
    $mayBeInBasket[] = $product;

    $basketIndex = \Arr::reset(array_map(function ($item) {
      $index = \Yii::app()->controller->basket->getCollection()->getIndex($item);
      return $index;
    }, $mayBeInBasket));

    return $basketIndex;
  }
}