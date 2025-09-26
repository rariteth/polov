<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var  $inPack
 * @var  $minOrderCount
 * @var  $mainUnit
 * @var  $calc
 * @var  $calcLabel
 * @var  $amountLabel
 * @var  $amountSuffix
 * @var  $unit
 * @var  $reserve
 */
?>
<price-component
    :reset-amount="true"
    :price-base="this.offer.price"
    :old-price-base="this.offer.oldPrice"
    :rate="this.offer.unitAmount"
    currency-suffix=" руб."
    :min-amount="this.offer.minValue"
    :price-amount-text="this.offer.priceAmountText"
    inline-template>
  <div class="product-card__price-block">
    <div>
      <table class="product-card__price-layout">
        <tr class="product-card__price-squaremeter">
            <th>Цена за 1 <?php echo $mainUnit?>:</th>
          <td>
            <div class="product-card__old-price" v-if="oldPriceBase"><span v-html="format(oldPriceBase)"><?php echo PriceHelper::price($model->getPriceOld(), ' руб.');?></span></div>
            <div class="product-card__price">
              <span v-html="format(priceBase)"><?php echo PriceHelper::price($model->getPrice(), ' руб.');?></span> / <?php echo $mainUnit;?>
            </div>
          </td>
        </tr>
        <tr class="mobile-column" style="<?php  echo (!$calc  ? 'display: none' :'')?>">
            <th><?php echo $calcLabel;?>:</th>
            <td><input type="number" step="0.01" min="0" class="inp" v-model.number="rateCalc"> <span class="unit"><?php echo $mainUnit;?></span></td>
        </tr>
        <tr class="mobile-column">
          <th><?php echo $amountLabel?>:</th>
          <td>
            <div class="spinner js-spinner-calc">
              <button class="spinner__control spinner__control--down js-spinner-calc-down"></button>
              <?php echo $this->basket->ui->inputAmountButtonAdd('.js-cart-basket-button, .js-cart-fast-button', [
                  'class' => 'inp',
                  'v-model.number' => "amountInput",
                  'data-min-value' => $minOrderCount,
                  // 'onClick' => "this.setSelectionRange(0, this.value.length)",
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
            <th  v-html="priceAmountText">В 1 <?php echo $unit;?> = <span> <?php echo $inPack?> <?php echo $mainUnit?></span></th>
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
    
    <?php if( $model->xml_sales_notes ) {?>
      <div class="product-card__minimal-offer"><?php echo $model->xml_sales_notes;?></div>
    <?php }?>

      <div class="product-card__economy" v-if="economySum" v-cloak>
        Вы экономите: <span v-html="format(economySum)"><?php echo PriceHelper::price(PriceHelper::getEconomy($model->getPriceOld(), $model->getPrice()), ' руб.');?></span>
      </div>
    </div>
    <div>
    <div class="product-card__total-price-label">Ваша цена:</div>
    <div class="product-card__total-price">
      <span v-html="format(priceSum)" class="price-sum" :class="{ 'has-old-price': oldPriceBase }"><?php echo PriceHelper::price($model->getPrice() * $inPack , ' руб.');?></span>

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
        <div class="product-card__total-text">Цена для юридических лиц не меняется</div>
    </div>
    <div class="product-card__controls">
    
    <?php
    if( count($model->getOffersWithParameter(false)) > 1 )
      echo $this->basket->ui->buttonAdd($model,
        'Добавить в корзину',
        array(
          'class' => 'js-cart-basket-button product-card__buy-btn product-card__buy-btn--no-active-state',
          'href' => $this->createUrl('order/firstStep'),
        ),
        \argilla\collection\ui\BasketUI::BT_ADD_ALWAYS
      );
    else
      echo $this->basket->ui->buttonAdd($model,
        array('Добавить в корзину', 'Перейти в корзину'),
        array(
          'class' => 'js-cart-basket-button product-card__buy-btn',
          'href' => $this->createUrl('order/firstStep'),
        ),
        \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
      );
    ?>

    <?php echo $this->basket->ui->getFastOrderUI()->button($model, 'Заказать в один клик', [
          'class' => 'js-cart-basket-button product-card__buy-btn fast-button',
        ],
        [
          'amountSuffix' => $amountSuffix,
          'amount' => $minOrderCount,
          'sum' => PriceHelper::price($model->getPrice() * $inPack , ' руб.'),
          'name' => $model->getName(),
          'url' => $this->curcity['url'].$model->getUrl(),
          'img' => $model->image->pre,
          'price' => PriceHelper::price($model->getPrice(), ' руб.'),
          'articul' => $model->getArticul() ? '<div class="fast-order-popup__product-article">Арт. '.$model->getArticul().'</div>' : ''
        ])?>
  </div>
    </div>
  </div>
</price-component>
