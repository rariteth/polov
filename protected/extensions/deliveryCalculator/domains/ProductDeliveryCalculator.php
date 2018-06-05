<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\domains;

use argilla\deliveryCalculator\interfaces\IProductDeliveryCalculator;
use argilla\order\domains\Delivery;

class ProductDeliveryCalculator extends AbstractDeliveryCalculator implements IProductDeliveryCalculator
{
  /**
   * @param \Product $product
   * @param $deliveryTypeId
   *
   * @return Delivery
   */
  public function calculateDelivery(\Product $product, $deliveryTypeId)
  {
    $associationId = $product->partition->id;

    return $this->calculateDeliveryByData($product->id, $product->getPrice(), $deliveryTypeId, [$associationId]);
  }

  public function calculateDeliveryByData($productId, $productPrice, $deliveryTypeId, $associationIdList = [])
  {
    $rule = $this->getPriorityRule($deliveryTypeId, $associationIdList, [$productId]);
    $delivery = new Delivery();
    $delivery->setTypeId($deliveryTypeId);
    $this->applyDeliveryRule($delivery, $rule, $productPrice);

    return $delivery;
  }

}