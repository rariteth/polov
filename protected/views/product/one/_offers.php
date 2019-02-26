<?php if( $offers = $model->getOffersWithParameter(false) ) {?>
  <?php if($defaultOffer = $model->getSomeOffer()) {?>
    <?php $parameter = $defaultOffer->getParameter()?>
    <div class="product-card__variants">
      <div class="product-card__variants-label"><?php echo $parameter['param_name']?>:</div>
      <div class="product-card__sizes">

        <offers-list-component :offers-list='<?=json_encode($offers)?>' inline-template>
          <div>
            <label class="item js-radio"
                   v-bind:class="{'is-checked': isActive(offer.id)}"
                   v-bind:data-size="offer.text"
                   v-for="offer in offersList"
                   @click="$root.offer = offer">{{offer.text}}</label>
          </div>
        </offers-list-component>

      </div>
    </div>
  <?php }?>
<?php }?>
