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

}