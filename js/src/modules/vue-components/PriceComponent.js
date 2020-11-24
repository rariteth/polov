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
    priceBase: {  // цена за 1 единицу товара
      type: Number,
    },
    oldPriceBase: { // старая цена за 1 единицу товара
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
    },
    rateSale: { // мин число продоваемых едеиниц
      type: Number,
      default: 1
    },
    minAmount: { // Минимальное число допустимых для заказа единиц
      type: Number,
      default: 1
    }

  },
  data() {
    return {
      amount: 1,
      userRateSaleRaw: 0,
      reserve: 0,
      checkAmountDelay: null
    }
  },
  computed: {
    price() {
      return this.round(this.priceBase * this.rateSale);
    },
    oldPrice() {
      return this.round(this.oldPriceBase * this.rateSale);
    },
    priceSum() {
      return this.round(this.priceBase * this.rateSale * this.amount);
    },
    oldPriceSum() {
      return this.round(this.oldPriceBase * this.rateSale * this.amount);
    },
    economySum() {
      if( this.oldPriceSum > 0 && this.oldPriceSum > this.priceSum)
        return this.oldPriceSum - this.priceSum;

      return 0;
    },
    userRateSale: {
      get() {
        return this.userRateSaleRaw ? this.userRateSaleRaw : this.rateSale;
      },
      set(newValue) {
        this.userRateSaleRaw = parseFloat(newValue);
      }
    }
/*    economyPercent() {
      if( !this.oldPrice )
        return 0;
      var percent = (this.price - this.oldPrice) * 100 / this.oldPrice;
      return Math.ceil(percent);
    },
    areaValue() {
      return parseFloat(this.area);
    },
    reserveValue() {
      return parseFloat(this.reserve);
    },
    reservedArea() {
      return this.areaValue + this.areaValue * this.reserveValue;
    },
    amount: {
      get() {
        return Math.ceil(this.itemArea);
      },
      set(newValue) {
        this.area = (newValue * this.itemArea * (1 - this.reserveValue)).toPrecision(3);
      }
    },*/
  },
  watch: {
    userRateSale() {
      if( this.checkAmountDelay )
        clearTimeout(this.checkAmountDelay);

      let self = this;

      this.checkAmountDelay = setTimeout(function() {
        self.amount = Math.ceil(self.userRateSaleRaw / self.rateSale);
        self.checkAmountDelay = null;
      }, 500)
    },
    amount() {
      this.userRateSaleRaw = this.round(this.amount * this.rateSale, 1);
    },
    reserve() {
      //this.amount = Math.ceil(this.reservedArea / this.itemArea);
    },
  },
  methods: {
    emptyAmountCheck(event) {
      if (!this.amount) {
        this.amount = this.minAmount;
      }
    },
    format(price) {
      if (price > 0)
        return price.toLocaleString('ru-RU') + this.currencySuffix;

      return this.emptyPriceText;
    },
    formatPercent(percent) {
      return `${percent}%`;
    },
/*    round(value) {
      return Math.ceil(value);
    },*/
    round(a,b) {
      b = b || 0;
      return Math.round(a*Math.pow(10,b))/Math.pow(10,b);
    }
  },
  mounted() {
    const vm = this;
    this.$nextTick(function() {
      $(this.$el).find('select.js-init-later').selectric({
        disableOnMobile: false,
        nativeOnMobile: true,
      }).on('change', function() {
        vm.reserve = $(this).val();
      });
    });
  },
};

export default PriceComponent;
