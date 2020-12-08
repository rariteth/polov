<?php
/**
 * Класс хелпер для хранения констант и логики конкретного проетка
 * Class SiteHelper
 */
class SiteHelper
{
  const PARAM_TYPE_ID = 19;

  /**
   * @param ProductOffer $model
   * @param string $pickpointId
   *
   * @return string
   */
  public static function pickpointButton($model, $pickpointId)
  {
    return Yii::app()->controller->basket->ui->buttonAdd(
      $model,
      'Выбрать',
      [
        'class' => 'btn js-set-store',
        'data-items' => CJSON::encode(['pickpoint' => $pickpointId])
      ],
      \argilla\collection\ui\BasketUI::BT_ADD_ALWAYS
    );
  }

  public static function getDiscountColorClass($discount)
  {
    if( $discount <= 10)
      return '';

    if( $discount <= 30 )
      return 'item--discount-red';

    return 'item--discount-purple';
  }

  public static function isRegionFreedDelivery(): bool
  {
    foreach(Yii::app()->controller->basket->getCollection() as $item)
    {
      $product = $item->getProduct();
      if( isset($product->category) && $product->category->free_delivery )
        return true;
    }

    return false;
  }
}