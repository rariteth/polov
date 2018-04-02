<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class GitinvestHelper
{
  public static function fastOrderButton(Product $model)
  {
    echo Yii::app()->controller->basket->ui->getFastOrderUI()->button($model, 'Купить в 1 клик', array('class' => 'product-card--fast-order-btn'), array(
      'url' => $model->getUrl(),
      'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $model->getImage()->pre,
      'name' => $model->name
    ));
  }

  public static function requestOrderButton(Product $model)
  {
    echo Yii::app()->controller->basket->ui->getRequestUI()->button($model, 'Оставить заявку', array('class' => 'product-card--buy-btn disabled'), array(
      'url' => $model->getUrl(),
      'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
      'img' => $model->getImage()->pre,
      'name' => $model->name,
    ));
  }

  public static function renderDeliveryInfo(Product $product, $htmlOptions = [])
  {
    $deliveryCalculator = new argilla\ext\onTime\DeliveryCalculator();
    $content = [];
    try
    {
      $delivery = $deliveryCalculator->calcDelivery(Yii::app()->location->getCurrentLocation()->getId(), [$product->createParcel()]);
      if( $totalCost = $delivery->getTotalCost() )
        $content[] = '<p>Стоимость доставки от '.$totalCost.' руб.</p>';

      $deliveryTime = [];
      if( $min = $delivery->getDeliveryPeriodMin() )
        $deliveryTime[] = $min;
      if( $max = $delivery->getDeliveryPeriodMax() )
        $deliveryTime[] = $max;

      if( !empty($deliveryTime) )
      {
        $content[] = '<p>Срок доставки: '.implode('-', $deliveryTime).' дня</p>';
      }
      $content[] = '<p>Принимаем к оплате <img alt="MasterCard" src="/i/pay-mastercard.png"> <img alt="VISA" src="/i/pay-visa.png"> <img alt="Наличные" src="/i/pay-cash.png"></p>';
    }
    catch(Exception $exception)
    {
      $content[] = $deliveryCalculator->getErrorInformation();
    }

    echo CHtml::tag('div', $htmlOptions, implode("\n", $content));
  }
}