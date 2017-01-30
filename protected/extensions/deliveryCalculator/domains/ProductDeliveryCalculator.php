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

    $rule = $this->getPriorityRule($deliveryTypeId, [$associationId], [$product->id]);
    $delivery = new Delivery();
    $this->applyDeliveryRule($delivery, $rule, $product->getPrice());

    return $delivery;
  }

  /**
   * @param $product ID продукта
   * @param $partition ID раздела
   * @param $price Цена товара
   * @param int $type Тип доставки
   *
   * @return string
   */
  public function getDeliverySum($product, $partition, $price, $type = 2)
  {
    $rule = $this->getPriorityRule($type, [$partition], [$product]);
    $delivery = new Delivery();
    $this->applyDeliveryRule($delivery, $rule, $price);
    return $delivery->getSum();
  }
}