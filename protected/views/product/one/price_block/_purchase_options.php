<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div class="product-card--credit-block">
  <div class="group credit-info">
    <?php if($model->isCreditAvailable()) { ?>
      <div class="item <?php echo $model->isRentAvailable() ? ' l-main ' : ' one-item '  ?>">
        <div class="btn credit-btn css-tooltip"
             data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк.">
          <?php echo $this->basket->ui->buttonOnCredit('Кредит', ['class' => 'inner'], '.product-card--buttons .js-card-basket-button'); ?>
          <span class="min-price">от <?php echo PriceHelper::price($model->getCreditPrice(), ' руб.', '') ?></span>
        </div>
      </div>
    <?php } ?>

    <?php if( $model->isRentAvailable() ) { ?>
      <div class="item <?php echo $model->isCreditAvailable() ? ' r-main ' : ' one-item ' ?>">
        <div class="btn rent-btn">
          <span class="inner js-rent-button" data-id="<?php echo $model->id ?>" data-type="Product" data-name="<?php echo $model->getName() ?>">Аренда</span>
          <span class="min-price">от <?php echo PriceHelper::price($model->getRentPrice(), ' руб.', '') ?></span>
        </div>
      </div>
    <?php } ?>
  </div>
</div>