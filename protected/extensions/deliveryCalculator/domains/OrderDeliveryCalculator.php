<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\domains;

use argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator;
use argilla\order\interfaces\IOrder;
use argilla\order\domains\Delivery;

class OrderDeliveryCalculator extends AbstractDeliveryCalculator implements IOrderDeliveryCalculator
{
  public function calculateDelivery(IOrder $order)
  {
    /**
     * @var Delivery $delivery
     */
    $delivery = $order->getDelivery();

    $deliveryRule = $this->getPriorityRule($delivery->getTypeId(), $this->getAssociationIdList($order), $this->getProductIdList($order));
    $this->applyDeliveryRule($delivery, $deliveryRule, $order->getSum());
  }

  /**
   * @param IOrder $order
   *
   * @return DeliveryRule[]
   */
  public function getCalculatedDeliveryList(IOrder $order)
  {
    $list = [];
    foreach($this->getActualDeliveryRuleList($this->getAssociationIdList($order), $this->getProductIdList($order)) as $id => $rule)
    {
      $delivery = new Delivery();
      $this->applyDeliveryRule($delivery, $rule, $order->getSum());
      $rule->setFreeDelivery($delivery->isFree());
      $rule->setPrice($delivery->getPrice());
      $list[$id] = $rule;
    }

    return $list;
  }

  /**
   * @param $id
   *
   * @return \argilla\deliveryCalculator\domains\DeliveryRule
   */
  public function getDeliveryById($id)
  {
    return $this->deliveryTypeRules[$id];
  }

  /**
   * @param IOrder $order
   *
   * @return array
   */
  protected function getAssociationIdList(IOrder $order)
  {
    $associationIdList = [];
    foreach($order->getProducts() as $product)
    {
      $associationIdList[] = $product->getPartitionId();
    }

    return $associationIdList;
  }

  /**
   * @param IOrder $order
   *
   * @return array
   */
  protected function getProductIdList(IOrder $order)
  {
    $productIdList = [];
    foreach($order->getProducts() as $product)
    {
      $productIdList[$product->getOwnerId()] = $product->getOwnerId();
    }

    return $productIdList;
  }
}