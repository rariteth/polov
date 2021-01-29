<?php
/**
 * @var BasketController $this
 * @var FActiveDataProvider $giftsDataProvider
 * @var array $_data_
 */
?>

<?php $this->basket->ui->ajaxUpdate(['ajax-basket-amount', 'ajax-total-price', 'ajax-gift', 'ajax-basket-discount-block'])?>

<div class="order-page">
  <div class="order-page__wrapper wrapper">
    <h1 class="order-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Корзина')?>
    </h1>

    <button class="mobile-back-link js-history-back only-small-mobile">Назад</button>

    <ul class="order-page__steps">
      <li class="step step--active"></li>
      <li class="step"><a href="<?php echo $this->createUrl('order/secondStep')?>"></a></li>
      <li class="step"></li>
    </ul>

    <div class="order-page__content">
      <div id="<?php echo OrderController::AJAX_BLOCK_ID?>">
        <?php
        $this->widget('FListView', [
          'tagName' => null,
          'itemsTagName' => null,
          'itemView' => 'products/_product_block',
          'template' => $this->renderPartial('products/_products', $_data_, true),
          'dataProvider'=> new FArrayDataProvider(iterator_to_array($this->basket->collection), array('pagination' => false)),
        ]);
        ?>
      </div>
      <div class="order-page__footer">

        <?php /* $this->widget('ReturnButtonWidget', array(
          'text' => 'Продолжить покупки',
          'htmlOptions' => array('class' => 'order-page--back-link')
        )) */ ?>

        <?php if(Yii::app()->hasModule('gift')) {?>
          <div id="ajax-gift">
            <?php $this->renderPartial('gift/_order_gifts')?>
          </div>
        <?php }?>

        <div class="order-page__summary">
          <table class="order-page__summary-table">
            <tr>
              <th>Количество товара</th>
              <td id="ajax-basket-amount"><?php echo $this->basket->countAmount();?></td>
            </tr>
            <tr id="ajax-basket-discount-block">
              <?php if( $discount = $this->basket->getSumWithoutDiscount() - $this->basket->getSum()  ) {?>
                <th>Ваша скидка</th>
                <td id="ajax-basket-discount"><?php echo PriceHelper::price($discount, ' руб.');?></td>
              <?php } else {?>
                <th colspan="2"></th>
              <?php }?>
            </tr>
            <?php if( Yii::app()->hasModule('promoCode') ) {?>
            <tr class="order-page__summary-promocode">
              <th>Применить промокод</th>
              <td>
                <?php $this->widget(argilla\modules\promoCode\components\widget\PromoCodeWidget::class, ['htmlOptions' => ['placeholder' => 'Введите промокод']]);?>
              </td>
            </tr>
            <?php }?>
            <tr class="order-page__summary-total">
              <th>Итого:</th>
              <td><span id="ajax-total-price"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
            </tr>
          </table>
          <a class="order-page__summary-submit" href="<?php echo $this->createUrl('order/secondStep')?>">Оформить заказ</a>
        </div>

      </div>
    </div>
  </div>
</div>

<?php $this->renderPartial('frontend.modules.abandonedCart.views.frontend')?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>
