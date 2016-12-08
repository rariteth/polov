<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\domains;

use argilla\order\interfaces\IDelivery;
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
   * @param $delivery IDelivery
   * @param DeliveryRule|null $deliveryRule
   * @param string $sum
   */
  protected function applyDeliveryRule(IDelivery $delivery, DeliveryRule $deliveryRule = null, $sum)
  {
    if( is_null($deliveryRule) )
    {
      return;
    }

    $this->calcDeliveryPrice($delivery, $deliveryRule, $sum);
    $this->calcDistancePrice($delivery, $deliveryRule);
  }

  protected function calcDeliveryPrice(IDelivery $delivery, DeliveryRule $deliveryRule, $sum)
  {
    $delivery->setName($deliveryRule->getTypeName());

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

  protected function calcDistancePrice(IDelivery $delivery, DeliveryRule $deliveryRule)
  {
    if( empty($deliveryRule->getDistancePrice()) || empty($delivery->getDistance()) )
      return;

    $distanceSum = $deliveryRule->getDistancePrice() * $delivery->getDistance();

    if( $delivery->isFree() )
    {
      $delivery->setFree(false);
      $delivery->setSum($distanceSum);
    }
    else
    {
      $delivery->setSum($delivery->getSum() +  $distanceSum);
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

      if( isset($productIdList[$productId]))
        return $rule;
    }

    return null;
  }

  protected function init()
  {
    $daoOrder = new \DaoOrder();

    $this->deliveryTypeRules = [];
    $deliveryTypeData = $daoOrder->getOrderDeliveryTypesByAttributes(['visible' => 1], false, 'id');
    foreach($deliveryTypeData as $id => $data)
    {
      $deliveryRule = new DeliveryRule();
      $deliveryRule->setName($data['name']);
      $deliveryRule->setTypeName($data['name']);
      $deliveryRule->setTypeId($data['id']);
      $deliveryRule->setDeliveryPrice($data['price']);
      $deliveryRule->setFreeLimit($data['free_delivery_price_limit']);
      $deliveryRule->setFreeDelivery($data['always_free_delivery']);
      $deliveryRule->setMinimalOrderSum($data['minimal_price']);
      $deliveryRule->setPriority(0);
      $deliveryRule->setDistancePrice($data['distance_price']);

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
    $deliveryTypesItemsData = $daoOrder->getOrderDeliveryTypeItemsByAttributes([]);
    foreach($deliveryTypesItemsData as $data)
    {
      $deliveryRule = new DeliveryRule();
      $deliveryRule->setName($data['name']);
      $deliveryRule->setTypeId($data['order_delivery_type_id']);
      $deliveryRule->setTypeName($this->deliveryTypeRules[$deliveryRule->getTypeId()]->getName());
      $deliveryRule->setDeliveryPrice($data['delivery_price']);
      $deliveryRule->setFreeLimit($data['free_limit']);
      $deliveryRule->setFreeDelivery($data['always_free_delivery']);
      $deliveryRule->setMinimalOrderSum(0);
      $deliveryRule->setPriority($data['priority'] + 1);
      $deliveryRule->setAssignmentId($data['assignment_id']);
      $deliveryRule->setDistancePrice($this->deliveryTypeRules[$deliveryRule->getTypeId()]->getDistancePrice());

      if( isset($productIdList[$data['id']]) )
        $deliveryRule->setProductIdList($productIdList[$data['id']]);

      $this->deliveryTypeItemRules[$deliveryRule->getTypeId()][] = $deliveryRule;
    }
  }
}