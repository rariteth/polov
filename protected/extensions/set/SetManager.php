<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\set;

use argilla\order\domains\Order;
use argilla\order\domains\Product;
use argilla\order\domains\ProductItem;
use argilla\order\interfaces\IProduct;
use Yii, DaoProduct, DaoAssociation, Arr, CDbCriteria, PriceHelper, WineHelper;

Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.share.components.dao.DaoAssociation');
Yii::import('frontend.share.helpers.PriceHelper');
Yii::import('frontend.share.helpers.WineHelper');
Yii::import('frontend.share.helpers.Arr');

class SetManager
{
  private $daoProduct;

  private $daoAssociation;

  public function __construct()
  {
    $this->daoProduct = new DaoProduct();
    $this->daoAssociation = new DaoAssociation();
  }

  public function getSetList($productId)
  {
    return $this->daoProduct->getProductsByAttributes(['id' => $this->getSetIdList($productId)]);
  }

  public function getSetIdList($productId)
  {
    $data = Arr::indexBy($this->daoAssociation->getAssociationsByAttributes([
      'src' => 'BProduct',
      'src_id' => $productId,
      'dst' => 'BProduct'
    ]), 'dst_id');

    return array_keys($data);
  }

  /** Проше обработать пачкой, а обновление для одной еденице пока не делать */
  public function refreshAll()
  {
    $criteria = new CDbCriteria();
    $criteria->condition = '`set` = 1';

    $products = $this->daoProduct->getProductsByCriteria($criteria);
    foreach($products as $parent)
    {
      $totalPrice = 0;
      $totalPriceOld = 0;
      $score = 0;

      $setList = $this->getSetList($parent['id']);
      foreach($setList as $set)
      {
        $price = $this->roundPrice($set['price']);
        $totalPrice += $price;
        $score += WineHelper::calcScore($price, $set['score_percent']);
      }

      if( $discountPercent = $this->detectDiscount($parent, 1) )
      {
        $totalPriceOld = $totalPrice;
        $totalPrice = $totalPrice - PriceHelper::calcPercent($totalPrice, $discountPercent);
      }

      if( $totalPriceOld <= $totalPrice )
        $totalPriceOld = 0;

      if( $this->roundPrice($parent['price']) !== $totalPrice || $this->roundPrice($parent['price_old']) !== $totalPriceOld || $this->roundPrice($parent['set_score']) !== $score )
      {
        $this->daoProduct->updateProduct(['price' => $totalPrice, 'price_old' => $totalPriceOld, 'set_score' => $score], $parent['id']);
      }
    }
  }

  public function detectDiscount($productData, $amount = 1)
  {
    if( $productData['set'] )
    {
      $discountData = json_decode($productData['set_discount_matrix'], true);

      foreach($discountData as $item)
      {
        $from = intval($item['from']);
        $to = empty($item['to']) ? 99999999 : intval($item['to']);

        if( $amount >= $from and $amount <= $to )
          return intval($item['discount']);
      }
    }

    return 0;
  }

  private function roundPrice($price)
  {
    return round(floatval($price));
  }
}