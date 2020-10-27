/**
 * Пример подключения в шаблоне
 * <price-component :price="this.offer.price" :old-price="this.offer.oldPrice" inline-template>
 * <div class="product-card__price-group">
 *   <div class="product-card__old-price" v-if="oldPrice">
 *     <span v-html="oldPriceFormatted"></span>
 *     <div class="product-card__discount" v-html="economyPercentFormatted"></div>
 *   </div>
 *   <div class="product-card__price" v-html="priceFormatted"><?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>');?></div>
 * </div>
 * </price-component>
 */

/**
 * @type {{props: {price: {type: NumberConstructor}, oldPrice: {type: NumberConstructor, default: number}, currencySuffix: {type: StringConstructor, default: string}, emptyPriceText: {type: StringConstructor, default: string}}, computed: {economyPercent(): (number|*), priceFormatted(): *, oldPriceFormatted(): *, economyPercentFormatted(): string}}}
 */
let PriceComponent = {
  props: {
    price: {
      type: Number,
    },
    oldPrice: {
      type: Number,
      default: 0,
    },
    currencySuffix: {
      type: String,
      default: ' <span class="currency"><span>₽</span></span>',
    },
    emptyPriceText: {
      type: String,
      default: ' <span class="call">Спец. цена, звоните!</span>'
    }
  },
  computed: {
    economyPercent() {
      if( !this.oldPrice )
        return 0;
      var percent = (this.price - this.oldPrice) * 100 / this.oldPrice;
      return Math.ceil(percent);
    },
    priceFormatted() {
      if (this.price > 0)
        return this.price.toLocaleString('ru-RU') + this.currencySuffix;

      return this.emptyPriceText;
    },
    oldPriceFormatted() {
      if (this.oldPrice > 0)
        return this.oldPrice.toLocaleString('ru-RU') + this.currencySuffix;

      return this.emptyPriceText;
    },
    economyPercentFormatted() {
      return `${this.economyPercent}%`;
    },
  },
};

export default PriceComponent;
