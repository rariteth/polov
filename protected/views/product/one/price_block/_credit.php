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
    <div class="group credit-info text-center">
      <div class="item one-item">
        <?php if( $model->isCreditAvailable() ) { ?>
          <div class="btn credit-btn css-tooltip"
               data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк.">
            <?php echo $this->basket->buttonOnCredit('Кредит', ['class' => 'inner'],  '.product-card--buttons .js-card-basket-button');?>
            <span class="min-price"><?php echo PriceHelper::price($model->getCreditPrice(), ' руб.', '')?></span>
          </div>
        <?php } ?>
      </div>

      <?php /* ?>
                              <div class="item r-main">
                                <div class="item--icon">
                                  <span><img src="/i/card-icon-instalments.png" alt="" /></span>
                                </div>
                                <div class="item--text">
                                  <a href="">Рассрочка</a> от 10 000 руб.
                                </div>
                              </div>
                                <?php */ ?>
    </div>
  </div>
<?php }?>
