<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>
<?php 
$inPack = floatval($model->value_in_pack);
$unitInPack = ViewHelper::unit($model->unit_in_pack);
$unit = ViewHelper::unit($model->unit);
?>

<price-component
    :price-base="this.offer.price"
    :old-price-base="this.offer.oldPrice"
    :rate="<?php echo $inPack ? $inPack : 1;?>"
    currency-suffix=" руб."
    min-amount="<?php echo $model->min_order_count;?>"
    inline-template>
  <div class="product-card__price-block">

      <table class="product-card__price-layout">
        <tr>
          <?php if( $inPack > 1 ) {?>
            <th>Цена за 1 <?php echo $unitInPack?>:</th>
          <?php } else {?>
            <th>Цена:</th>
          <?php }?>
          <td>
            <div class="product-card__old-price" v-if="oldPriceBase"><span v-html="format(oldPriceBase)"><?php echo PriceHelper::price($model->getPriceOld(), ' руб.');?></span></div>
            <div class="product-card__price">
              <span v-html="format(priceBase)"><?php echo PriceHelper::price($model->getPrice(), ' руб.');?></span>
              <?php if( $unit && $inPack > 1 ) {?>/ <?php echo $unit;?><?php }?>
            </div>
          </td>
        </tr>
        <?php if( $inPack > 1 ) {?>
        <tr class="mobile-column">
          <th>Для Вашей площади:</th>
          <td><input type="text" class="inp" v-model.number="rateCalc" > <span class="unit">м&sup2;</span></td>
        </tr>
        <tr class="mobile-column">
          <th>Нужно использовать:</th>
          <td>
            <div class="spinner js-spinner-calc">
              <button class="spinner__control spinner__control--down js-spinner-calc-down"></button>
              <?php echo $this->basket->ui->inputAmountButtonAdd('.js-cart-basket-button', [
                  'class' => 'inp',
                  'v-model.number' => "amountInput",
                  'data-min-value' => $model->min_order_count ? $model->min_order_count : 1,
                  //'v-on.change' => "changeAmount()",
                  //'v-on.keyup' => "changeAmount()",
                  'onClick' => "this.setSelectionRange(0, this.value.length)",
                  //'@keyup' => 'emptyAmountCheck',
                  //'onInput' => "$(this).change()",
                  ],
                  $model->min_order_count ? $model->min_order_count : 1
              )?>
              <button class="spinner__control spinner__control--up js-spinner-calc-up"></button>
              <span class="spinner__units"><?php echo ViewHelper::unit($model->unit);?> (<?php echo $inPack?>) <?php echo $unitInPack;?></span>
            </div>
            <span class="unit only-small-mobile"><?php echo ViewHelper::unit($model->unit);?> (<?php echo $inPack?>) <?php echo $unitInPack;?></span>
          </td>
        </tr>
        <tr class="product-card__price-amount mobile-column">
          <th>В одной упаковке: <span> <?php echo $inPack?> м&sup2;</span></th>
          <td>
              <span class="select-container text-select">
                <select class="js-init-later" v-model="reserve">
                  <option value="0" selected>без запаса</option>
                  <option value="0.05">с запасом 5%</option>
                  <option value="0.1">с запасом 10%</option>
                </select>
              </span>
            <i class="text-hint">
              <div class="text-hint__content text-hint__content--small">
                <div class="text-container">
                  <p class="sb">Запас на подрезку</p>
                  <p class="nn">
                    5% При прямой укладке<br>
                    10% При Диагональной укладке
                  </p>
                  <p class="nn">
                    Рекомендуемый запас к&nbsp;чистой площади пола<br>
                    кратно пачке в&nbsp;большую сторону.
                  </p>
                </div>
              </div>
            </i>
          </td>
        </tr>
        <?php }?>
      </table>

      <?php if( $model->min_order_count > 0 ) {?>
        <div class="product-card__minimal-offer">Мин. заказ <?php echo $model->min_order_count * $inPack;?><?php echo $unitInPack;?>. Предоплата.</div>
      <?php }?>

      <div class="product-card__economy" v-if="economySum">
        Вы экономите: <span v-html="format(economySum)"><?php echo PriceHelper::price(PriceHelper::getEconomy($model->getPriceOld(), $model->getPrice()), ' руб.');?></span>
      </div>
    <div class="product-card__total-price-label">Ваша цена:</div>
    <div class="product-card__total-price">
      <span v-html="format(priceSum)"><?php echo PriceHelper::price($model->getPrice() * $inPack , ' руб.');?></span>
      <i class="text-hint">
        <div class="text-hint__content">
          <div class="text-container">
            <p>Lorem ipsum dolor sit amet, consectetur, adipisicing elit. In autem cupiditate similique, molestias quisquam, vero quasi nisi praesentium amet nemo sit doloremque ea alias reprehenderit modi incidunt est ipsa aliquid?</p>
          </div>
        </div>
      </i>
    </div>
  </div>
</price-component>