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
$unitInPack = ViewHelper::unit($model->unit_in_pack); //единица измерения
$unit = ViewHelper::unit($model->unit); //единица продажи

$showInPack = $inPack != 1 && !empty($inPack);
$mainUnit = $unitInPack ? $unitInPack : $unit; // подставляется единаца в зависимосте от условия
$otherUnit = $unitInPack;
$calc = $unitInPack && $showInPack;
$reserve = $model->unit_in_pack == 1 && $model->unit == 4;// 1 - м2; 4 - уп
$amountLabel = $calc ? 'Нужно использовать' : 'Количество';
$calcLabel = $model->unit_in_pack == 1 ? 'Для Вашего метража' : 'Сколько вам нужно';
if( $unitInPack != $unit )
{
  $amountSuffix = $unit;
  if($showInPack)
    $amountSuffix .= ' (<span v-html="needUse">'.$inPack.'</span>) '.$unitInPack;
}
else
{
  $amountSuffix = $unit;
}

$minOrderCount = $model->min_order_count > 0 ? $model->min_order_count : 1;
?>
<price-component
    :price-base="this.offer.price"
    :old-price-base="this.offer.oldPrice"
    :rate="<?php echo $inPack ? $inPack : 1;?>"
    currency-suffix=" руб."
    min-amount="<?php echo $minOrderCount;?>"
    inline-template>
  <div class="product-card__price-block">

      <table class="product-card__price-layout">
        <tr>
            <th>Цена за 1 <?php echo $mainUnit?>:</th>
          <td>
            <div class="product-card__old-price" v-if="oldPriceBase"><span v-html="format(oldPriceBase)"><?php echo PriceHelper::price($model->getPriceOld(), ' руб.');?></span></div>
            <div class="product-card__price">
              <span v-html="format(priceBase)"><?php echo PriceHelper::price($model->getPrice(), ' руб.');?></span> / <?php echo $mainUnit;?>
            </div>
          </td>
        </tr>
        <?php if( $calc ) {?>
          <tr class="mobile-column">
            <th><?php echo $calcLabel;?>:</th>
            <td><input type="number" step="0.01" min="0" class="inp" v-model.number="rateCalc"> <span class="unit"><?php echo $mainUnit;?></span></td>
          </tr>
        <?php }?>
        <tr class="mobile-column">
          <th><?php echo $amountLabel?>:</th>
          <td>
            <div class="spinner js-spinner-calc">
              <button class="spinner__control spinner__control--down js-spinner-calc-down"></button>
              <?php echo $this->basket->ui->inputAmountButtonAdd('.js-cart-basket-button', [
                  'class' => 'inp',
                  'v-model.number' => "amountInput",
                  'data-min-value' => $minOrderCount,
                  'onClick' => "this.setSelectionRange(0, this.value.length)",
                  ],
                $minOrderCount
              )?>
              <button class="spinner__control spinner__control--up js-spinner-calc-up"></button>
              <span class="spinner__units"><?php echo $amountSuffix;?></span>
            </div>
            <span class="unit only-small-mobile"><?php echo $amountSuffix?></span>
          </td>
        </tr>
        <tr class="product-card__price-amount mobile-column">
          <?php if(  $unit != $mainUnit ) {?>
            <th>В 1 <?php echo $unit;?> = <span> <?php echo $inPack?> <?php echo $mainUnit?></span></th>
          <?php }?>
          <?php if( $reserve ) {?>
          <td>
              <span class="select-container text-select">
                <select class="js-init-later" v-model="reserve">
                  <option value="0" selected>без запаса</option>
                  <option value="0.05">с запасом 5%</option>
                  <option value="0.1">с запасом 10%</option>
                </select>
              </span>

            <!--noindex-->
            <i class="text-hint hint-anchor">
              <div class="text-hint__content text-hint__content--small hint-content">
                <div class="text-container">
                  <?php echo $this->textTemplateRegister('Подсказка в карточке (Запас в калькуляторе)', 'frontend.views.default.product.card.calculator');?>
                </div>
              </div>
            </i>
            <!--/noindex-->
          </td>
          <?php }?>
        </tr>

      </table>

      <?php /*if( $model->min_order_count > 0 ) {?>
        <div class="product-card__minimal-offer">Мин. заказ <?php echo $model->min_order_count * $inPack;?><?php echo $unitInPack;?>. Предоплата.</div>
      <?php }*/?>
    <?php if( $model->xml_sales_notes ) {?>
      <div class="product-card__minimal-offer"><?php echo $model->xml_sales_notes;?></div>
    <?php }?>

      <div class="product-card__economy" v-if="economySum" v-cloak>
        Вы экономите: <span v-html="format(economySum)"><?php echo PriceHelper::price(PriceHelper::getEconomy($model->getPriceOld(), $model->getPrice()), ' руб.');?></span>
      </div>
    <div class="product-card__total-price-label">Ваша цена:</div>
    <div class="product-card__total-price">
      <span v-html="format(priceSum)"><?php echo PriceHelper::price($model->getPrice() * $inPack , ' руб.');?></span>

      <!--noindex-->
      <i class="text-hint hint-anchor only-small-mobile">
        <div class="text-hint__content text-hint__content--small hint-content">
          <div class="text-container">
            <?php echo $this->textTemplateRegister('Подсказка в карточке (Запас в калькуляторе)', 'frontend.views.default.product.card.calculator');?>
          </div>
        </div>
      </i>
      <!--/noindex-->

      <?php /*
      <i class="text-hint hint-anchor">
        <div class="text-hint__content hint-content">
          <div class="text-container">
            <p>Lorem ipsum dolor sit amet, consectetur, adipisicing elit. In autem cupiditate similique, molestias quisquam, vero quasi nisi praesentium amet nemo sit doloremque ea alias reprehenderit modi incidunt est ipsa aliquid?</p>
          </div>
        </div>
      </i>
      */?>

    </div>
  </div>
</price-component>
