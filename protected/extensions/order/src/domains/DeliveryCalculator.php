<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

use argilla\ext\order\interfaces\IProduct;
use \Arr;

use argilla\ext\order\interfaces\IDelivery;
use argilla\ext\order\interfaces\IDeliveryCalculator;
use argilla\ext\order\interfaces\IOrder;

class DeliveryCalculator implements IDeliveryCalculator
{
  /**
   * @var \DaoOrder $daoOrder
   */
  private $daoOrder;

  /**
   * @var DeliveryRule[]
   */
  protected $deliveryTypeRules;

  /**
   * @var DeliveryRule[]
   */
  protected $deliveryTypeItemRules;

  public function calculateDelivery(IOrder $order)
  {
    $this->lazyInit();

    $deliveryRule = $this->getDeliveryRule($order->getDelivery()->getTypeId(), $order->getProducts());
    $this->applyDeliveryRule($order->getDelivery(), $deliveryRule, $order->getSum());
  }

  public function getCalculatedDeliveryList(IOrder $order)
  {
    $list = [];
    foreach($this->getActualDeliveryRuleList($order) as $id => $rule)
    {
      $delivery = new Delivery();
      $this->applyDeliveryRule($delivery, $rule, $order->getSum());
      $rule->setFreeDelivery($delivery->isFree());
      $rule->setDeliveryPrice($delivery->getSum());
      $list[$id] = $rule;
    }

    return $list;
  }

  /**
   * @param IOrder $order
   *
   * @return DeliveryRule[]
   */
  protected function getActualDeliveryRuleList(IOrder $order)
  {
    $this->lazyInit();

    $deliveryRuleList = [];
    foreach($this->deliveryTypeRules as $item)
    {
      $deliveryRuleList[$item->getTypeId()] = $this->getDeliveryRule($item->getTypeId(), $order->getProducts());
    }

    return $deliveryRuleList;
  }

  /**
   * @param integer $deliveryTypeId
   * @param IProduct[] $products
   *
   * @return null
   */
  protected function getDeliveryRule($deliveryTypeId, $products)
  {
    if( !$mainMethod = $this->getDeliveryRuleByTypeId($deliveryTypeId) )
      return null;

    foreach($products as $product)
    {
      if( !$rule = $this->getDeliveryRuleByTypeIdAndAssociationId($deliveryTypeId, $product->getPartitionId()) )
        continue;

      if( $rule->getPriority() > $mainMethod->getPriority() )
        $mainMethod = $rule;
    }

    return $mainMethod;
  }

  /**
   * @param $delivery IDelivery
   * @param $deliveryRule DeliveryRule
   * @param string $sum
   */
  protected function applyDeliveryRule(IDelivery $delivery, DeliveryRule $deliveryRule, $sum)
  {
    if( is_null($deliveryRule) )
    {
      $delivery->setTypeId(0);
      $delivery->setFree(false);
      $delivery->setSum(0);
      return;
    }

    if( $deliveryRule->isFreeDelivery() )
    {
      $delivery->setFree(true);
      $delivery->setSum(0);
      return;
    }

    if( !empty($deliveryRule->getFreeLimit()) && $deliveryRule->getFreeLimit() <= $sum )
    {
      $delivery->setFree(true);
      $delivery->setSum(0);
      return;
    }

    $delivery->setFree(false);
    $delivery->setSum($deliveryRule->getDeliveryPrice());
  }

  /**
   * @param $typeId
   *
   * @return DeliveryRule
   */
  protected function getDeliveryRuleByTypeId($typeId)
  {
    return Arr::get($this->deliveryTypeRules, $typeId);
  }

  /**
   * @param $typeId
   * @param $associationId
   *
   * @return null|DeliveryRule
   */
  protected function getDeliveryRuleByTypeIdAndAssociationId($typeId, $associationId)
  {
    /**
     * @var DeliveryRule[] $deliveryTypeRules
     */
    if( !($deliveryTypeRules = Arr::get($this->deliveryTypeItemRules, $typeId)) )
      return null;

    foreach($deliveryTypeRules as $rule)
    {
      if( $rule->getAssignmentId() == $associationId )
        return $rule;
    }

    return null;
  }

  protected function lazyInit()
  {
    $this->daoOrder = new \DaoOrder();

    $this->deliveryTypeRules = [];
    $deliveryTypeData = $this->daoOrder->getOrderDeliveryTypesByAttributes(['visible' => 1], false, 'id');
    foreach($deliveryTypeData as $id => $data)
    {
      $deliveryRule = new DeliveryRule();
      $deliveryRule->setName($data['name']);
      $deliveryRule->setTypeId($data['id']);
      $deliveryRule->setDeliveryPrice($data['price']);
      $deliveryRule->setFreeLimit($data['free_delivery_price_limit']);
      $deliveryRule->setFreeDelivery($data['always_free_delivery']);
      $deliveryRule->setMinimalOrderSum($data['minimal_price']);
      $deliveryRule->setPriority(0);

      $this->deliveryTypeRules[$id] = $deliveryRule;
    }

    $this->deliveryTypeItemRules = [];
    $deliveryTypesItemsData = $this->daoOrder->getOrderDeliveryTypeItemsByAttributes([]);
    foreach($deliveryTypesItemsData as $id => $data)
    {
      $deliveryRule = new DeliveryRule();
      $deliveryRule->setName($data['name']);
      $deliveryRule->setTypeId($data['order_delivery_type_id']);
      $deliveryRule->setDeliveryPrice($data['delivery_price']);
      $deliveryRule->setFreeLimit($data['free_limit']);
      $deliveryRule->setFreeDelivery(false);
      $deliveryRule->setMinimalOrderSum(0);
      $deliveryRule->setPriority($data['priority'] + 1);
      $deliveryRule->setAssignmentId($data['assignment_id']);

      $this->deliveryTypeItemRules[$deliveryRule->getTypeId()][] = $deliveryRule;
    }
  }
}