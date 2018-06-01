<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OnTimeHelper
{

  /**
   * @param Product[]|IteratorAggregate $products
   *
   * @return \argilla\ext\onTime\Parcel[]
   */
  public static function createParcelList($products)
  {
    $parcelList = [];
    foreach($products as $product)
    {
      $amount = !empty($product->collectionAmount) ? $product->collectionAmount :  1;

      $parcel = $product->createParcel();
      for($i = 0; $i < $amount; $i++)
      {
        $parcelList[] = $parcel;
      }
    }

    return $parcelList;
  }

  /**
   * @param argilla\order\interfaces\IOrder $order
   *
   * @return argilla\ext\onTime\Parcel
   * @internal param $products
   */
  public static function createParcelListByOrder(\argilla\order\interfaces\IOrder $order)
  {
    $parcelList = [];
    foreach($order->getProducts() as $product)
    {
      $amount = !empty($product->collectionAmount) ? $product->collectionAmount :  1;

      $parcel = self::createParcelByOrderProduct($product);
      for($i = 0; $i < $amount; $i++)
      {
        $parcelList[] = $parcel;
      }
    }

    return $parcelList;    
  }
  
  public static function createParcelByOrderProduct(\argilla\order\interfaces\IProduct $product)
  {
    $parcel = new argilla\ext\onTime\Parcel();

    if( $weight = $product->items()->getItemByType('weight') )
      $parcel->setWeight(PriceHelper::clear($weight->getValue()));

    if( $width = $product->items()->getItemByType('width') )
      $parcel->setWidth(PriceHelper::clear($width->getValue()));

    if( $height = $product->items()->getItemByType('height') )
      $parcel->setHeight(PriceHelper::clear($height->getValue()));

    if( $length = $product->items()->getItemByType('length') )
      $parcel->setLength(PriceHelper::clear($length->getValue()));

    $parcel->setDeclaredPrice($product->getPrice());

    $parcel->setCashOnDelivery(0);

    return $parcel;
  }
  
  /**
   * @param \argilla\order\interfaces\IDelivery $delivery
   *
   * @return string
   */
  public static function createDeliveryInfo($delivery)
  {
    $content = [];
    if( $delivery->isValid() )
    {
      if( $delivery->getPrice() )
        $content[] = '<p>Стоимость доставки: '.$delivery->getPrice().' руб.</p>';

      if( $deliveryPeriod = ViewHelper::deliveryPeriodToText($delivery) )
      {
        $content[] = '<p>Срок доставки: '.$deliveryPeriod.' '.Utils::plural($delivery->getMaxPeriod(), 'день,дня,дней').'</p>';
      }
    }
    else
    {
      $content[] = Yii::app()->controller->textBlockRegister('', 'Стоимость доставки уточняйте у менеджера');
    }

    return implode("\n", $content);
  }
}
