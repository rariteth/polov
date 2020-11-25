<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>


<?php if( $offers = $model->getOffersWithParameter(false) ) {?>

    <?php if($defaultOffer = $model->getSomeOffer()) {?>
      <?php $parameter = $defaultOffer->getParameters()?>
      <div class="product-card__variants">
        <div class="product-card__variants-label"><?php echo $parameter->name?>:</div>
        <div class="product-card__sizes">

          <offers-list-component :offers-list='<?=json_encode($offers)?>' inline-template>
            <div>
              <label class="item js-radio"
                     v-bind:class="getClass(offer)"
                     v-bind:data-size="offer.text"
                     v-for="offer in offersList"
                     @click="click(offer)">{{offer.text}}</label>
            </div>
          </offers-list-component>
        </div>
      </div>
    <?php }?>

  <?php } ?>

<price-component :price="this.offer.price" :old-price="this.offer.oldPrice" :item-area="2.23" currency-suffix=" руб." inline-template>
  <div class="product-card__price-block">
      <div class="product-card__variants">
        <div class="product-card__variants-group">
          <div class="product-card__variants-label">Цвет:</div>
          <ul class="product-card__variants-list">
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-color">Коричневый
              </label>
            </li>
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-color">Черный
              </label>
            </li>
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-color">Натуральный
              </label>
            </li>
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-color">Серый
              </label>
            </li>
          </ul>
        </div>
        <div class="product-card__variants-group">
          <div class="product-card__variants-label">Длина:</div>
          <ul class="product-card__variants-list">
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-length">2 м
              </label>
            </li>
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-length">3 м
              </label>
            </li>
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-length">4 м
              </label>
            </li>
            <li>
              <label class="radio js-radio">
                <input type="radio" name="product-length">6 м
              </label>
            </li>
          </ul>
        </div>
      </div>
      <div class="product-card__amount">
        <span class="product-card__amount-label">Количество:</span>
        <div class="spinner js-spinner">
          <button class="spinner__control spinner__control--down js-spinner-down"></button>
          <input type="text" class="inp" value="1">
          <button class="spinner__control spinner__control--up js-spinner-up"></button>
        </div>
      </div>
      <div class="product-card__minimal-offer">Мин. заказ 10 тыс. руб. Предоплата.</div>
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