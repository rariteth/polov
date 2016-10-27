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
  protected $products = [];

  protected $orderProducts = [];

  protected $orderProductHistories = [];

  protected $orderPayments = [];

  protected $orderDeliveries = [];

  protected $orderPaymentTypes = [];

  protected $orderDeliveryTypes = [];

  protected $promoCodesData = [];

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

  protected $callcenterOperators;

  public function __construct(CDbCriteria $criteria, $table = DaoOrder::ORDER_TABLE, $chunkSize = 1000)
  {
    parent::__construct($criteria, $table, $chunkSize);
    $this->init();

    $this->daoOrder = new DaoOrder();
    $this->daoProduct = new DaoProduct();
    $this->orderPaymentTypes = $this->daoOrder->getOrderPaymentTypesByAttributes([], true, 'id');
    $this->orderDeliveryTypes = $this->daoOrder->getOrderDeliveryTypesByAttributes([], true, 'id');
    $this->daoOrderPromoCode = new DaoOrderPromoCode();
    $this->daoUser = new DaoUser();
    $this->callcenterOperators = $this->daoUser->getUsersByAttributes(['callcenter_operator' => 1], false, 'id');
  }

  public function current()
  {
    $orderContainer = new OrderContainer(parent::current());
    if( isset($this->orderProducts[$orderContainer->id]) )
    {
      $orderContainer->setProducts($this->orderProducts[$orderContainer->id]);
      $orderContainer->setProductHistories($this->orderProductHistories);
    }

    $orderContainer->setDeliveryData($this->orderDeliveries, $this->orderDeliveryTypes);
    $orderContainer->setPaymentData($this->orderPayments, $this->orderPaymentTypes);

    if( isset($this->promoCodesData[$orderContainer->id]) )
      $orderContainer->setPromoCode(Arr::get($this->promoCodesData[$orderContainer->id], 'promo_code'));

    if( $callcenterOperator = Arr::get($this->callcenterOperators, $orderContainer->getContractor()->getInnerId()) )
    {
      if( $operatorCode =  Arr::get($callcenterOperator, 'callcenter_operator_id') )
        $orderContainer->setOperatorCode($operatorCode);
    }

    return $orderContainer;
  }

  public function clearCache()
  {
    $this->products = [];
    $this->orderProducts = [];
    $this->orderProductHistories = [];
    $this->orderDeliveries = [];
    $this->orderPayments = [];
    $this->promoCodesData = [];
  }

  public function afterFetchData()
  {
    $orderProductData = $this->daoOrder->getOrderProductsByAttributes(['order_id' => $this->getKeys()]);
    $this->orderProducts = Arr::indexBy($orderProductData, 'order_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    $orderProductIdList = Arr::extractColumns($orderProductData, 'id');
    $this->orderProductHistories = $this->daoOrder->getOrderProductHistoriesByAttributes(['order_product_id' => $orderProductIdList], false, 'order_product_id');

    $productIdList = Arr::extractColumns($this->orderProductHistories, 'product_id');
    $this->products = $this->daoProduct->getProductsByAttributes(['id' => $productIdList], false, 'id');

    $this->orderDeliveries = $this->daoOrder->getOrderDeliveriesByAttributes(['order_id' => $this->getKeys()], false, 'order_id');
    $this->orderPayments = $this->daoOrder->getOrderPaymentsByAttributes(['order_id' => $this->getKeys()], false, 'order_id');

    $this->promoCodesData = $this->daoOrderPromoCode->getOrderPromoCodes(['order_id' => $this->getKeys()], false, 'order_id');
  }
}