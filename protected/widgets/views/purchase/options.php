<?php
/**
 * @var PurchaseOptions $this
 * @var array|null $credit
 * @var array|null $rent
 */
?>
<div class="product-card--credit-block">
  <div class="group credit-info">
    <?php if( $credit !== null ) { ?>
      <div class="<?php echo $credit['class'] ?>">
        <div class="btn credit-btn css-tooltip"
             data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк.">
          <?php echo $this->owner->basket->ui->buttonOnCredit('Кредит', ['class' => 'inner'], '.product-card--buttons .js-card-basket-button'); ?>
          <span class="min-price"><?php echo PriceHelper::price($credit['price'], ' руб.', '') ?></span>
        </div>
      </div>
    <?php } ?>

    <?php if( $rent !== null ) { ?>
      <div class="<?php echo $rent['class'] ?>">
        <div class="btn rent-btn">
          <span class="inner js-rent-button" data-id="<?php echo $this->model->id ?>">Аренда</span>
          <span class="min-price">от <?php echo PriceHelper::price($rent['price'], ' руб.', '') ?></span>
        </div>
      </div>
    <?php } ?>
  </div>
</div>