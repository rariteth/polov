<?php

namespace argilla\modules\discount\components;

use argilla\modules\discount\models\Discount;
use Arr;
use CDbCriteria;

class DiscountService
{
  public function setDiscountForDataProvider(\CActiveDataProvider $dataProvider)
  {
    $this->setDiscount($dataProvider);
  }

  public function setDiscountForArray(array $products)
  {
    $this->setDiscount(new \CArrayDataProvider($products));
  }

  protected function setDiscount(\CDataProvider $dataProvider)
  {
    $productsIdList = $dataProvider->getKeys();

    $criteria = new CDbCriteria();
    $criteria->addInCondition('dst_id', $productsIdList);
    $criteria->addColumnCondition([
      'dst' => 'BProduct',
      'src' =>\argilla\modules\discount\models\BDiscount::class
    ]);
    $daoAssociation = new \DaoAssociation();
    $data = $daoAssociation->getAssociationsByCriteria($criteria);

    $discountIdGroupedByProductId = [];
    $discountIdList = [];
    foreach($data as $datum)
    {
      $discountIdGroupedByProductId[$datum['dst_id']][$datum['src_id']] = $datum['src_id'];
      $discountIdList[$datum['src_id']] = $datum['src_id'];
    }
    $discounts = Arr::indexBy(Discount::model()->findAllByPk($discountIdList), 'id');

    foreach($dataProvider->getData() as $product)
    {
      $discountIdList = [];
      /** @var \Product $product */
      if( isset($discountIdGroupedByProductId[$product->id]) )
      {
        $discountIdList = $discountIdGroupedByProductId[$product->id];
      }

      $this->setMaxDiscount($product, Arr::extract($discounts, $discountIdList));
    }
  }

  protected function setMaxDiscount($product, $discountList)
  {
    $discount = null;
    array_walk($discountList, function ($item) use(&$discount) {
      if(!$discount || floatval($item->discount_percent) > floatval($discount->discount_percent))
        $discount = $item;
    });

    if($discount)
      $product->setDiscountPercent($discount->discount_percent);
  }
}