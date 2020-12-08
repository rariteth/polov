<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\deliveryCalculator\domains;

use argilla\order\interfaces\IOrderDelivery;
use \Arr;
use \Yii;

Yii::import('frontend.share.components.dao.DaoAssociation');
Yii::import('frontend.share.components.dao.DaoOrder');
class AbstractDeliveryCalculator
{
  /**
   * @var DeliveryRule[]
   */
  protected $deliveryTypeRules;

  /**
   * @var DeliveryRule[]
   */
  protected $deliveryTypeItemRules;

  public function __construct()
  {
    $this->init();
  }

  /**
   * @param array $associationIdList
   *
   * @return DeliveryRule[]
   */
  protected function getActualDeliveryRuleList(array $associationIdList, array $productIdList = [])
  {
    $deliveryRuleList = [];
    foreach($this->deliveryTypeRules as $item)
    {
      $deliveryRuleList[$item->getTypeId()] = $this->getPriorityRule($item->getTypeId(), $associationIdList, $productIdList);
    }

    return $deliveryRuleList;
  }

  /**
   * @param integer $deliveryTypeId
   * @param array $associationIdList
   * @param array $productIdList
   *
   * @return null
   */
  protected function getPriorityRule($deliveryTypeId, array $associationIdList, array $productIdList = [])
  {
    if( !$mainRule = $this->getDeliveryRuleByTypeId($deliveryTypeId) )
      return null;

    foreach($associationIdList as $associationId)
    {
      if( !($rule = $this->getDeliveryRuleByTypeIdAndAssociationId($deliveryTypeId, $associationId)) )
        continue;

      if( $rule->getPriority() > $mainRule->getPriority() )
        $mainRule = $rule;
    }

    foreach($productIdList as $productId)
    {
      if( !($rule = $this->getDeliveryRuleByTypeIdAndProductId($deliveryTypeId, $productId)) )
        continue;

      if( $rule->getPriority() > $mainRule->getPriority() )
        $mainRule = $rule;
    }


    return $mainRule;
  }

  /**
   * @param $delivery IOrderDelivery
   * @param DeliveryRule|null $deliveryRule
   * @param string $sum
   */
  protected function applyDeliveryRule(IOrderDelivery $delivery, DeliveryRule $deliveryRule = null, $sum)
  {
    if( is_null($deliveryRule) )
    {
      return;
    }

    $this->calcDeliveryPrice($delivery, $deliveryRule, $sum);
    $this->calcDistancePrice($delivery, $deliveryRule);
  }

  protected function calcDeliveryPrice(IOrderDelivery $delivery, DeliveryRule $deliveryRule, $sum)
  {
    $delivery->setName($deliveryRule->getTypeName());

    if( $deliveryRule->isFree() )
    {
      $delivery->setFree(true);
      $delivery->setPrice(0);

      return;
    }

    if( !empty($deliveryRule->getFreeLimit()) && $deliveryRule->getFreeLimit() <= $sum )
    {
      $delivery->setFree(true);
      $delivery->setPrice(0);

      return;
    }

    $delivery->setPrice($deliveryRule->getPrice());
    if( $dependedSumList = $deliveryRule->getDependentSum() )
    {
      $dependedSum = Arr::reset(array_filter($dependedSumList, function ($data) use($sum) {
        return intval($data['from']) <= $sum && intval($data['to']) > $sum;
      }));

      if( $dependedSum )
        $delivery->setPrice($dependedSum['price']);
    }

    $delivery->setFree(false);
    $delivery->setMaxPeriod($deliveryRule->getMaxPeriod());
    $delivery->setMinPeriod($deliveryRule->getMinPeriod());
  }

  protected function calcDistancePrice(IOrderDelivery $delivery, DeliveryRule $deliveryRule)
  {
    if( empty($deliveryRule->getDistancePrice()) || empty($delivery->getDistance()) )
      return;

    $distanceSum = $deliveryRule->getDistancePrice() * $delivery->getDistance();

    if( $delivery->isFree() )
    {
      $delivery->setFree(false);
      $delivery->setPrice($distanceSum);
    }
    else
    {
      $delivery->setPrice($delivery->getPrice() + $distanceSum);
    }
  }

  /**
   * @param $typeId
   *
   * @return DeliveryRule
   */
  private function getDeliveryRuleByTypeId($typeId)
  {
    return Arr::get($this->deliveryTypeRules, $typeId);
  }

  /**
   * @param $typeId
   * @param $associationId
   *
   * @return null|DeliveryRule
   */
  private function getDeliveryRuleByTypeIdAndAssociationId($typeId, $associationId)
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

  private function getDeliveryRuleByTypeIdAndProductId($typeId, $productId)
  {
    /**
     * @var DeliveryRule[] $deliveryTypeRules
     */
    if( !($deliveryTypeRules = Arr::get($this->deliveryTypeItemRules, $typeId)) )
      return null;

    foreach($deliveryTypeRules as $rule)
    {
      if( !($productIdList = $rule->getProductIdList()) )
        continue;

      if( isset($productIdList[$productId]) )
        return $rule;
    }

    return null;
  }

  protected function init()
  {
    $daoOrder = new \DaoOrder();

    $this->deliveryTypeRules = [];
    $deliveryTypeData = $daoOrder->getOrderDeliveryTypes(['visible' => 1], false, 'id');
    foreach($deliveryTypeData as $id => $data)
    {
      $deliveryRule = new DeliveryRule();
      $deliveryRule->setName($data['name']);
      $deliveryRule->setTypeName($data['name']);
      $deliveryRule->setTypeId($data['id']);
      $deliveryRule->setPrice($data['price']);
      $deliveryRule->setFreeLimit($data['free_delivery_price_limit']);
      $deliveryRule->setFree($data['always_free_delivery']);
      $deliveryRule->setMinimalOrderSum($data['minimal_price']);
      $deliveryRule->setPriority(0);
      $deliveryRule->setDistancePrice($data['distance_price']);
      $deliveryRule->setMinPeriod($data['min_delivery_period']);
      $deliveryRule->setMaxPeriod($data['max_delivery_period']);

      if($data['price_dependent_sum'])
      {
         $dependentSum = !empty($data['price_dependent_sum_data']) ? json_decode($data['price_dependent_sum_data'], true) : [];
         $deliveryRule->setDependentSum($dependentSum);
      }

      $this->deliveryTypeRules[$id] = $deliveryRule;
    }

    $daoAssociation = new \DaoAssociation();
    $data = $daoAssociation->getAssociationsByAttributes([
      'src_frontend' => 'OrderDeliveryTypeItem',
      'dst_frontend' => 'Product',
    ]);

    $productIdList = [];
    foreach($data as $item)
    {
      $productIdList[$item['src_id']][$item['dst_id']] = $item['dst_id'];
    }

    $this->deliveryTypeItemRules = [];
    $deliveryTypesItemsData = $daoOrder->getOrderDeliveryTypeItems([]);
    foreach($deliveryTypesItemsData as $data)
    {
      if( !isset($this->deliveryTypeRules[$data['order_delivery_type_id']]) )
      {
        continue;
      }

      $deliveryRule = new DeliveryRule();
      $deliveryRule->setName($data['name']);
      $deliveryRule->setTypeId($data['order_delivery_type_id']);
      $deliveryRule->setTypeName($this->deliveryTypeRules[$deliveryRule->getTypeId()]->getName());
      $deliveryRule->setPrice($data['delivery_price']);
      $deliveryRule->setFreeLimit($data['free_limit']);
      $deliveryRule->setFree($data['always_free_delivery']);
      $deliveryRule->setMinimalOrderSum(0);
      $deliveryRule->setPriority($data['priority'] + 1);
      $deliveryRule->setAssignmentId($data['assignment_id']);
      //$deliveryRule->setDistancePrice($this->deliveryTypeRules[$deliveryRule->getTypeId()]->getDistancePrice());
      $deliveryRule->setDistancePrice($data['distance_price']);
      $deliveryRule->setMinPeriod($data['min_delivery_period']);
      $deliveryRule->setMaxPeriod($data['max_delivery_period']);

      if( isset($productIdList[$data['id']]) )
        $deliveryRule->setProductIdList($productIdList[$data['id']]);

      $this->deliveryTypeItemRules[$deliveryRule->getTypeId()][] = $deliveryRule;
    }
  }
}