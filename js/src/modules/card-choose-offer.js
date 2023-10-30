/**
 * Подключение в common.js
 *   import './modules/card-choose-offer.js';
 *
 * Пример подключения в шаблоне
 * <div id="js-card-price-app" class="product-card__controls-column" data-default-offer='<?=$model->getBasketObjectJson()?>' data-target-button=".js-cart-basket-button">

 * <offers-list-component :offers-list='<?=json_encode($offers)?>' inline-template>
 *  <div>
 *    <label class="item js-radio" v-bind:class="{'is-checked': isActive(offer.id)}" v-bind:data-size="offer.text"
 *           v-for="offer in offersList" @click="$root.offer = offer">{{offer.text}}</label>
 *  </div>
 * </offers-list-component>
 *
 * <price-component :price="this.offer.price" :old-price="this.offer.oldPrice" inline-template>
 * <div class="product-card__price-group">
 *   <div class="product-card__old-price" v-if="oldPrice">
 *     <span v-html="oldPriceFormatted"></span>
 *     <div class="product-card__discount" v-html="economyPercentFormatted"></div>
 *   </div>
 *   <div class="product-card__price" v-html="priceFormatted"><?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>');?></div>
 * </div>
 * </price-component>
 *
 * </div>
 *
 */
import PriceComponent from './vue-components/PriceComponent.js';
import OffersListComponent from './vue-components/OffersListComponent.js';

window.initPriceApp = function(selector = '#js-card-price-app') {
  if( !$(selector).length )
    return;

  let cardPriceApp = new Vue({
    el: selector,
    components: {
      'price-component': PriceComponent,
      'offers-list-component': OffersListComponent,
    },
    data: {
      offer: {},
      targetButton: '',
      targetFastButton: '',
    },
    mounted: function() {
      this.$nextTick(function() {
        this.offer = JSON.parse(this.$el.getAttribute('data-default-offer'));
        this.targetButton = this.$el.getAttribute('data-target-button');
        this.targetFastButton = this.$el.getAttribute('data-target-fast-button');
        // $(this.$el).find('select.js-init-later').selectric({
        //   disableOnMobile: false,
        //   nativeOnMobile: true,
        // });
      });
    },
    watch: {
      //Обнавляем данные на кнопке купить
      offer: function(val, oldVal) {

        this.$refs.priceComponent.resetAmountByMinAmount();

        let data = $(this.targetButton).data();
        $.extend(data, val.basketData);
        $(this.targetButton).data(data);
        $(this.targetFastButton).data(data);
      }
    }
  });
}

window.initPriceApp('#' + $('.js-card-price-app').attr('id'));
