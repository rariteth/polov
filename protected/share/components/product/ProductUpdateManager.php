<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.components.dao.*');

Yii::import('frontend.share.helpers.*');

class ProductUpdateManager
{
  /**
   * @var DaoOffer
   */
  protected $daoOffers;

  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  public function __construct()
  {
    $this->init();
  }

  public function updateByProductIdList($productIdList = array())
  {
    $offers = Arr::indexBy($this->daoOffers->getOffersByAttributes(array('product_id' => $productIdList)), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    $updateProductData = array();
    foreach($offers as $productId => $productOffers)
    {
      $updateProductData[$productId] = $this->findOfferWithOptimalPrice($productOffers);
    }

    $this->updateProducts($updateProductData);
  }

  protected function findOfferWithOptimalPrice(array $offers)
  {
    uasort($offers, SortingHelper::sortBy(array('visible' => SortingHelper::DESC, 'dump' => SortingHelper::DESC, 'price_old' => SortingHelper::DESC, 'price' => SortingHelper::ASC)));

    return Arr::reset($offers);
  }

  protected function updateProducts(array $updateProductData)
  {
    if( empty($updateProductData) )
      return;

    foreach($updateProductData as $productId => $offer)
    {
      $this->daoProduct->updateProduct(array(
        'price' => $offer['price'],
        'price_old' => $offer['price_old'],
        'dump' => $offer['dump'],
        'price_raw' => $offer['price_raw'],
      ), $productId);
    }
  }

  protected function init()
  {
    $this->daoOffers = new DaoOffer();
    $this->daoProduct = new DaoProduct();
  }
}