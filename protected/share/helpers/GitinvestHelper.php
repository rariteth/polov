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
   * @param $deliveryInformation argilla\ext\onTime\DeliveryInformation
   *
   * @return string
   */
  public static function renderDeliveryInfo($deliveryInformation)
  {
    $content = [];
    if( $deliveryInformation->isValid() )
    {
      if( $deliveryInformation->getDeliveryPrice() )
        $content[] = '<p>Стоимость доставки: '.$deliveryInformation->getDeliveryPrice().' руб.</p>';

      if( $deliveryPeriod = $deliveryInformation->getDeliveryPeriodText() )
      {
        $content[] = '<p>Срок доставки: '.$deliveryPeriod.' '.Utils::plural($deliveryInformation->getDeliveryMaxPeriod(), 'день,дня,дней').'</p>';
      }
    }
    else
    {
      $content[] = Yii::app()->controller->textBlockRegister('', 'Стоимость доставки уточняйте у менеджера');
    }

    return implode("\n", $content);
  }
}
