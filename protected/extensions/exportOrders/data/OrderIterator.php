<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.*');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.extensions.promoCode.DaoOrderPromoCode');
/**
 * Class OrderIterator
 */
class OrderIterator extends AbstractSqlIterator
{
  protected $orderProducts = [];

  protected $orderProductHistories = [];

  protected $orderPayments = [];

  protected $orderDeliveries = [];

  protected $orderPaymentTypes = [];

  protected $orderDeliveryTypes = [];

  protected $promoCodesData = [];

  protected $orderProductsItems = [];

  protected $giftOffers = [];

  protected $callcenterOperators;

  /**
   * @var DaoOrder
   */
  protected $daoOrder;

  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoOrderPromoCode
   */
  protected $daoOrderPromoCode;

  /**
   * @var DaoUser
   */
  protected $daoUser;

  /**
   * @var DaoOffer
   */
  protected $daoOffers;

  public function __construct(CDbCriteria $criteria, $table = DaoOrder::ORDER_TABLE, $chunkSize = 1000)
  {
    parent::__construct($criteria, $table, $chunkSize);
    $this->init();

    $this->daoOrder = new DaoOrder();
    $this->orderPaymentTypes = $this->daoOrder->getOrderPaymentTypesByAttributes([], true, 'id');
    $this->orderDeliveryTypes = $this->daoOrder->getOrderDeliveryTypesByAttributes([], true, 'id');
    $this->daoOrderPromoCode = new DaoOrderPromoCode();
    $this->daoUser = new DaoUser();
    $this->callcenterOperators = $this->daoUser->getUsersByAttributes(['callcenter_operator' => 1], false, 'id');
    $this->daoOffers = new DaoOffer();
  }

  public function current()
  {
    $orderContainer = new OrderContainer(parent::current());

    $this->setOrderProducts($orderContainer);

    $orderContainer->setDeliveryData($this->orderDeliveries, $this->orderDeliveryTypes);
    $orderContainer->setPaymentData($this->orderPayments, $this->orderPaymentTypes);

    if( isset($this->promoCodesData[$orderContainer->id]) )
      $orderContainer->setPromoCode(Arr::get($this->promoCodesData[$orderContainer->id], 'promo_code'));

    if( $callcenterOperator = Arr::get($this->callcenterOperators, $orderContainer->getContractor()->getOperatorId()) )
    {
      if( $operatorCode =  Arr::get($callcenterOperator, 'callcenter_operator_id') )
        $orderContainer->setOperatorCode($operatorCode);
    }

    return $orderContainer;
  }

  public function clearCache()
  {
    $this->orderProducts = [];
    $this->orderProductHistories = [];
    $this->orderDeliveries = [];
    $this->orderPayments = [];
    $this->promoCodesData = [];
    $this->orderProductsItems = [];
  }

  protected function afterFetchData()
  {
    $orderProductData = $this->daoOrder->getOrderProductsByAttributes(['order_id' => $this->getKeys()], false, 'id');
    $this->orderProducts = Arr::indexBy($orderProductData, 'order_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $orderProductIdList = array_keys($orderProductData);
    $this->orderProductHistories = $this->daoOrder->getOrderProductHistoriesByAttributes(['order_product_id' => $orderProductIdList], false, 'order_product_id');
    $this->orderProductsItems = $this->daoOrder->getOrderProductItemsByAttributes(['order_product_id' => $orderProductIdList], false, 'order_product_id');

    $this->setGifts($orderProductData);

    $this->orderDeliveries = $this->daoOrder->getOrderDeliveriesByAttributes(['order_id' => $this->getKeys()], false, 'order_id');
    $this->orderPayments = $this->daoOrder->getOrderPaymentsByAttributes(['order_id' => $this->getKeys()], false, 'order_id');
    $this->promoCodesData = $this->daoOrderPromoCode->getOrderPromoCodes(['order_id' => $this->getKeys()], false, 'order_id');
  }

  protected function setOrderProducts(OrderContainer $orderContainer)
  {
    if( isset($this->orderProducts[$orderContainer->id]) )
    {
      $orderContainer->setProducts($this->orderProducts[$orderContainer->id]);
      $orderContainer->setProductHistories($this->orderProductHistories);
      $orderContainer->setGifts($this->orderProducts[$orderContainer->id], $this->giftOffers);
    }
  }

  protected function extractGifts(array $orderProducts, $giftType)
  {
    $gifts = [];

    foreach($orderProducts as $product)
    {
      if( !($items = Arr::get($this->orderProductsItems, $product['id'])) )
        continue;

      foreach($items as $item)
      {
        if( Arr::get($item, 'type') !== $giftType )
          continue;

        $gifts[$product['id']][$item['pk']] = $item['pk'];
      }
    }

    return $gifts;
  }

  protected function setGifts(array $orderProductData)
  {
    $gifts = $this->extractGifts($orderProductData, SportivHelper::GIFT_OFFER_TYPE);
    $giftIdList = [];
    foreach($gifts as $giftList)
    {
      $giftIdList = Arr::mergeAssoc($giftIdList, $giftList);
    }

    $giftsData = $this->daoOffers->getOffersByAttributes(['id' => $giftIdList], false, 'id');

    foreach($gifts as $orderProductId => $giftList)
    {
      foreach($giftList as $giftId)
      {
        $this->giftOffers[$orderProductId][$giftId] = $giftsData[$giftId];
      }
    }
  }
}