/**
 * Пирмер подключения в шаблоне:
 * <?php $offers = $model->getOffersWithParameter(false) ?>
 * <offers-list-component :offers-list='<?=json_encode($offers)?>' inline-template>
 *  <div>
 *    <label class="item js-radio" v-bind:class="getClass(offer)" v-bind:data-size="offer.text"
 *           v-for="offer in offersList" @click="click(offer)">{{offer.text}}</label>
 *  </div>
 * </offers-list-component>
 */

/**
 * @type {{props: {selectedId: {type: NumberConstructor}, offersList: {type: ArrayConstructor}}, methods: {isActive(*): *}}}
 */
let OffersListComponent = {
  data() {
    return {
      expanded: false,
    };
  },
  props: {
    selectedId: {
      type: Number,
    },
    offersList: {
      type: Array,
    },
    selectedClass: {
      type: String,
      default: 'is-checked'
    },
    disabledClass: {
      type: String,
      default: 'disabled'
    }
  },
  methods: {
    isActive(id) {
      return this.$root.offer.id == id;
    },
    click(offer) {
      if( offer.disabled )
        return;

      this.$root.offer = offer
    },
    getClass(offer) {
      let classArray = [];

      if( this.isActive(offer.id) )
        classArray.push(this.selectedClass);

      if( offer.disabled )
        classArray.push(this.disabledClass);

      return classArray.join(' ');
    }
  }
};

export default OffersListComponent;
