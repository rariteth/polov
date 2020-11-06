<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>
<price-component :price="this.offer.price" :old-price="this.offer.oldPrice" :item-area="2.23" currency-suffix=" руб." inline-template>
  <div class="product-card__price-block">

      <table class="product-card__price-layout">
        <tr>
          <th>Цена за 1 <?php echo ViewHelper::unit($model->unit_in_pack)?>:</th>
          <td>
            <div class="product-card__old-price" v-if="oldPrice">
              <span v-html="oldPriceFormatted"></span>
              <?php // <div class="product-card__discount" v-html="economyPercentFormatted"></div> ?>
            </div>
            <div class="product-card__price"><span v-html="priceFormatted"><?php echo PriceHelper::price($model->getPrice(), ' руб.');?></span> / м&sup2;</div>
          </td>
        </tr>
        <tr class="mobile-column">
          <th>Для Вашей площади:</th>
          <td><input type="text" class="inp" value="<?php echo floatval($model->value_in_pack)?>" v-model.number="area" @keyup="emptyAmountCheck"> <span class="unit">м&sup2;</span></td>
        </tr>
        <tr class="mobile-column">
          <th>Нужно использовать:</th>
          <td>
            <div class="spinner js-spinner">
              <button class="spinner__control spinner__control--down js-spinner-down"></button>
              <input type="text" class="inp" value="1" v-model.number="amount">
              <button class="spinner__control spinner__control--up js-spinner-up"></button>
              <span class="spinner__units"><?php echo ViewHelper::unit($model->unit);?> (<?php echo floatval($model->value_in_pack)?>) <?php echo ViewHelper::unit($model->unit_in_pack);?></span>
            </div>
            <span class="unit only-small-mobile"><?php echo ViewHelper::unit($model->unit);?> (<?php echo floatval($model->value_in_pack)?>) <?php echo ViewHelper::unit($model->unit_in_pack);?></span>
          </td>
        </tr>
        <tr class="product-card__price-amount mobile-column">
          <th>В одной упаковке: <span> 2.23 м&sup2;</span></th>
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
      </table>


      <div class="product-card__minimal-offer">Мин. заказ 1,512м2. Предоплата.</div>
      <div class="product-card__economy">
        Вы экономите: <span>1 699 руб.</span>
      </div>
    <div class="product-card__total-price-label">Ваша цена:</div>
    <div class="product-card__total-price">
      3 789 руб.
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