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
    rate: { // мин едеиниц (цена задана ни мин единицу)
      type: Number,
      default: 1
    },
    minAmount: { // Минимальное число допустимых для заказа единиц
      default: 1
    }

  },
  data() {
    return {
      amount: this.minAmount,
      rateInner: this.rate * this.minAmount,
      reserve: 0,
      reserveRateBackup: 0,
    }
  },
  computed: {
    price() {
      return this.round(this.priceBase * this.rate);
    },
    oldPrice() {
      return this.round(this.oldPriceBase * this.rate);
    },
    priceSum() {
      return this.round(this.priceBase * this.rate * this.getAmount());
    },
    oldPriceSum() {
      return this.round(this.oldPriceBase * this.rate * this.getAmount());
    },
    economySum() {
      if( this.oldPriceSum > 0 && this.oldPriceSum > this.priceSum)
        return this.oldPriceSum - this.priceSum;

      return 0;
    },
    rateCalc: {
      get() {
        return isNaN(this.rateInner) ? "" : this.rateInner;
      },
      set(newValue) {
        this.setRate(newValue)
        this.resetReserve();
      }
    },
    amountInput: {
      get() {
        return this.amount;//this.amount < this.minAmount ? this.minAmount : this.amount ;
      },
      set(newValue) {
        //if( newValue < this.minAmount)
        //  newValue = this.minAmount;
        this.amount = newValue;
        this.rateInner = this.round(this.getAmount() * this.rate, 1);
        this.resetReserve();
      }
    }
/*    economyPercent() {
      if( !this.oldPrice )
        return 0;
      var percent = (this.price - this.oldPrice) * 100 / this.oldPrice;
      return Math.ceil(percent);
    },*/
  },
  watch: {
    reserve() {
      if( this.reserveRateBackup == 0 )
        this.reserveRateBackup = this.rateCalc;

      if( this.reserve == 0 && this.reserveRateBackup > 0 ) {
        this.setRate(this.reserveRateBackup)
        this.reserveRateBackup = 0;
      }
      else if(this.reserve > 0) {
       let result = (this.reserveRateBackup + (parseFloat(this.reserveRateBackup) * parseFloat(this.reserve))).toPrecision(3);
        this.setRate(result);
      }
    },
  },
  methods: {
    getAmount() {
      return this.amount < this.minAmount ? this.minAmount : this.amount
    },
    setRate(rate) {
      this.rateInner = parseFloat(rate);
      this.calcAmount(this.rateCalc);
    },
    resetReserve() {
      this.reserveRateBackup = 0;
      $('.js-init-later').val(0).change().selectric("refresh");
    },
    calcAmount(inputRate) {
      let val = Math.ceil(inputRate / this.rate);
      this.amount = val;
    },
    changeAmount(event) {
      if(this.amount < this.minAmount)
        this.amount = this.minAmount;
    },
/*    emptyAmountCheck(event) {
      if (!this.amount || this.amount < this.minAmount) {
        this.amount = this.minAmount;
      }
    },*/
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
