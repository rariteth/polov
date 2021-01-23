<?php

namespace argilla\modules\discount\components;

use argilla\core\db\Transaction;
use argilla\elasticSearch\common\commands\ElasticSearchCommand;
use argilla\modules\discount\models\Discount;
use Arr,Yii;
use CDbCriteria;

Yii::import('frontend.commands.ProductCommand');

class DiscountService
{
  public function refresh()
  {
    Transaction::getInstance()->beginTransaction();
    try
    {
      $this->resetDiscount();
      $this->setDiscount();
      //\Yii::app()->eventManager->trigger(\ProductCommand::EVENT_NEED_UPDATE_PRODUCTS);
      \Yii::app()->eventManager->trigger(ElasticSearchCommand::EVENT_NEED_INDEX_PRODUCTS_FACET);
      Transaction::getInstance()->commitTransaction();
    }
    catch(\Throwable $throwable)
    {
      Transaction::getInstance()->rollbackTransaction();
    }
  }

  public function resetDiscount()
  {
    $this->resetProductsDiscounts();
    $this->resetOffersDiscounts();
  }

  public function refreshDiscountByCurrency($currencyId, $rate)
  {
    $criteria = new CDbCriteria();
    $criteria->condition = 'o.discount_id > 0';
    $criteria->addCondition('p.currency_id = '.$currencyId);
    $condition = $criteria->toArray()['condition'];

    $set = "o.price_without_discount = o.price_raw * {$rate}, o.price_old = o.price_without_discount";
    $set .= " ,o.price = (o.price_raw * {$rate} - (o.price_raw * {$rate} * o.discount_percent / 100))";
    $sql = "UPDATE `{{product_offer}}` AS o";
    $sql .= " JOIN `{{product}}` AS p ON p.id = o.product_id\n\r";
    $sql .= " SET ".$set."\n\r";
    $sql .= " WHERE ".$condition;

    \Yii::app()->db->getSchema()->commandBuilder->createSqlCommand($sql)->execute();
  }

  public function updateOfferPrice(\BOffer $offer, $price)
  {
    $offer->price_old = $offer->price_without_discount;
    $offer->price_without_discount = $price;
    $offer->price = $this->calcDiscountPrice($price, $offer->discount_percent);
  }

  protected function calcDiscountPrice($price, $discountPercent)
  {
    return $price - ((floatval($discountPercent)/100) * $price);
  }

  protected function resetProductsDiscounts()
  {
    $criteria = new CDbCriteria();
    $criteria->condition = 'discount_id > 0';
    $condition = $criteria->toArray()['condition'];

    $set = "price = price_without_discount, price_old = price_old_without_discount";
    $set .= ", price_without_discount = 0, price_old_without_discount = 0, discount_id = 0, discount_percent = 0";
    $sql = "UPDATE `{{product}}`";
    $sql .= " SET ".$set;
    $sql .= " WHERE ".$condition;

    \Yii::app()->db->getSchema()->commandBuilder->createSqlCommand($sql)->execute();
  }

  /**
   * Откл
   * @throws \CDbException
   */
  protected function resetOffersDiscounts()
  {
    $criteria = new CDbCriteria();
    $criteria->condition = 'discount_id > 0';
    $condition = $criteria->toArray()['condition'];

    $set = "price = price_without_discount, price_old = price_old_without_discount";
    $set .= ", price_without_discount = 0, price_old_without_discount = 0, discount_id = 0, discount_percent = 0";
    $sql = "UPDATE `{{product_offer}}`";
    $sql .= " SET ".$set;
    $sql .= " WHERE ".$condition;

    \Yii::app()->db->getSchema()->commandBuilder->createSqlCommand($sql)->execute();
  }

  protected function setDiscount()
  {
    $discounts = $this->getActiveDiscounts();

    $forAllProducts = array_filter($discounts, function (Discount $discount) {
      return $discount->for_all_products;
    });

    if(empty($forAllProducts))
    {
      $forPartProducts = array_filter($discounts, function (Discount $discount) {
        return !$discount->for_all_products;
      });

      array_walk($forPartProducts, function (Discount $discount) {
        $this->setProductsDiscount($discount, $this->getProductIdList([$discount->id]));
      });

    }
    else
    {
      $this->setProductsDiscount(reset($forAllProducts), null);
    }
  }

  protected function setProductsDiscount(Discount $discount, $productIdList)
  {
    if(is_array($productIdList) && empty($productIdList))
      return;

    $criteria = new CDbCriteria();
    $criteria->addCondition('discount_id = 0');
    //$criteria->addCondition('visible = 1');

    if( !empty($productIdList) )
      \SqlHelper::setFastInCondition($criteria, 'id', $productIdList, \SqlHelper::INT_TYPE);

    $percent = $discount->discount_percent;
    $percentIndex = floatval($percent)/100;
    $discountId = $discount->id;
    $condition = $criteria->toArray()['condition'];
    $set = "price_without_discount = price, price_old_without_discount = price_old";
    $set .= ", price_old = price, price = (price - (price * {$percentIndex})), discount_id = {$discountId}, discount_percent = '{$percent}'";
    $sql = "UPDATE `{{product}}`";
    $sql .= " SET ".$set;
    $sql .= " WHERE ".$condition;

    \Yii::app()->db->getSchema()->commandBuilder->createSqlCommand($sql)->execute();

    $this->setOffersDiscount($discount, $productIdList);
  }

  protected function setOffersDiscount(Discount $discount, $productIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('discount_id = 0');
    //$criteria->addCondition('visible = 1');

    if( !empty($productIdList) )
      \SqlHelper::setFastInCondition($criteria, 'product_id', $productIdList, \SqlHelper::INT_TYPE);

    $percent = $discount->discount_percent;
    $percentIndex = floatval($percent)/100;
    $discountId = $discount->id;
    $condition = $criteria->toArray()['condition'];
    $set = "price_without_discount = price, price_old_without_discount = price_old";
    $set .= ", price_old = price, price = (price - (price * {$percentIndex})), discount_id = {$discountId}, discount_percent = '{$percent}'";
    $sql = "UPDATE `{{product_offer}}`";
    $sql .= " SET ".$set;
    $sql .= " WHERE ".$condition;

    \Yii::app()->db->getSchema()->commandBuilder->createSqlCommand($sql)->execute();
  }

  protected function getProductIdList($discountIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('src_id', $discountIdList);
    $criteria->addColumnCondition([
      'dst' => 'BProduct',
      'src' =>\argilla\modules\discount\models\BDiscount::class
    ]);
    $daoAssociation = new \DaoAssociation();

    return array_keys(Arr::indexBy($daoAssociation->getAssociationsByCriteria($criteria), 'dst_id'));
  }

  protected function getActiveDiscounts()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('active', 1);
    $criteria->addCondition('periods.date_from <= now() AND periods.date_to > now()');
    $criteria->addCondition('discount_percent > 0');
    $criteria->order = 'discount_percent DESC';
    $criteria->index = 'id';

    $discounts = Discount::model()->with('periods')->findAll($criteria);

    return $discounts;
  }
}