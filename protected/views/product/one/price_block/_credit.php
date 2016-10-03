<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<?php if( $model->isAvailable() ) {?>
  <div class="product-card--credit-block">
    <div class="group credit-info">
      <?php if( $model->isCreditAvailable() ) { ?>
        <div class="item l-main">
          <div class="btn credit-btn css-tooltip"
               data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк.">
            <?php echo $this->basket->buttonOnCredit('Кредит', ['class' => 'inner'],  '.product-card--buttons .js-card-basket-button');?>
            <span class="min-price"><?php echo PriceHelper::price($model->getCreditPrice(), ' руб.', '')?></span>
          </div>
        </div>
      <?php } ?>

      <?php /*?>
      <div class="item r-main">
        <div class="btn rent-btn">
          <span class="inner js-rent-button">Аренда</span>
          <span class="min-price">от 10 000 руб.</span>
        </div>
      </div>
      <?php */?>
    </div>
  </div>
<?php }?>
