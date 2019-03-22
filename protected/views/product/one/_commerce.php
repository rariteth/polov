<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>

<div id="js-card-price-app" class="product-card__controls-column" data-default-offer='<?=$model->getBasketObjectJson()?>' data-target-button=".js-cart-basket-button">
  <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
    <div class="product-card__availability product-card__availability--not-avail">Под заказ</div>
  <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
    <div class="product-card__availability product-card__availability--not-avail">Под заказ</div>
  <?php } else { ?>
    <div class="product-card__availability product-card__availability--avail">В наличии</div>
  <?php }?>

  <?php if( $offers = $model->getOffersWithParameter(false) ) {?>

    <?php if($defaultOffer = $model->getSomeOffer()) {?>
      <?php $parameter = $defaultOffer->getParameter()?>
      <div class="product-card__variants">
        <div class="product-card__variants-label"><?php echo $parameter->name?>:</div>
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
        <a class="product-card__sizes-chart-link" href="">Таблица размеров</a>
      </div>
    <?php }?>

  <?php }?>

  <?php if( $colors = $model->getColors() ) {?>
    <div class="product-card__variants">
      <div class="product-card__variants-label">Цвет:</div>
      <div class="product-card__colors">

        <?php $currentColorVariantId = ($colorParameter = $model->getParameterByKey('color')) ? $colorParameter->variant->id : null?>
        <?php foreach($colors as $color) {?>
          <a class="item<?php echo $currentColorVariantId == $color['variantId'] ? ' is-checked' : ''?>" href="<?php echo $color['url'];?>">
            <span class="item__color" style="background: <?php echo $color['color']?>"></span>
          </a>
        <?php }?>
      </div>
    </div>
  <?php }?>

  <div class="product-card__price-block">
    <price-component :price="this.offer.price" :old-price="this.offer.oldPrice" inline-template>
      <div class="product-card__price-group">
        <div class="product-card__old-price" v-if="oldPrice">
          <span v-html="oldPriceFormatted"></span>
          <div class="product-card__discount" v-html="economyPercentFormatted"></div>
        </div>
        <div class="product-card__price" v-html="priceFormatted"><?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>');?></div>
      </div>
    </price-component>

    <div class="product-card__controls">
      <?php echo $this->basket->ui->buttonAdd($model,
        array('Купить', 'В корзину'),
        array(
          'class' => 'js-cart-basket-button product-card__buy-btn',
          'href' => $this->createUrl('order/firstStep'),
        ),
        \argilla\collection\ui\BasketUI::BT_ADD_ALWAYS
      )?>

      <?php echo $this->basket->ui->getFastOrderUI()->button($model, 'Купить в один клик', ['class' => 'product-card__fast-order-link'], [
        'name' => $model->getName(),
        'url' => $model->getUrl(),
        'img' => $model->image->pre
      ])?>
    </div>
  </div>

  <div class="product-card__actions">
    <div class="item">
      <?php echo $this->favorite->ui->buttonAdd($model, 'В избранное', array('class' => 'product-card__favorite-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE) ?>
    </div>
    <div class="item">
      <?php echo $this->compare->ui->buttonAdd($model, 'В сравнение', array('class' => 'product-card__compare-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE) ?>
    </div>
    <div class="item">
      <a class="product-card__share-btn" href="">Поделиться</a>
      <div class="product-card__share-socials ya-share2" data-services="facebook,vkontakte,odnoklassniki,twitter" data-bare></div>
    </div>
  </div>

  <div class="product-card__delivery">
    <div class="product-card__delivery-caption">Доставка</div>
    <div class="product-card__delivery-text">
      <p>Ваш город: <a class="js-geolocation-anchor" href="#">Москва</a></p>
      <p>
        Стоимость доставки - 500 рублей в пределах МКАД,<br>
        срок доставки 2-3 дня
      </p>
    </div>
    <div class="product-card__delivery-more-link">
      <a href="">Подробнее о доставке</a>
    </div>
  </div>

</div>