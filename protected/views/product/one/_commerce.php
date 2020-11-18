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
  <?php /*
  <?php if( $offers = $model->getOffersWithParameter(false) ) {?>

    <?php if($defaultOffer = $model->getSomeOffer()) {?>
      <?php $parameter = $defaultOffer->getParameter()?>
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

  */ ?>

  <?php if( $offers = $model->getOffersWithParameter(false) ) {?>

    <?php if($defaultOffer = $model->getSomeOffer()) {?>
      <?php $parameter = $defaultOffer->getParameter()?>
      <div class="product-card__variants">
        <div class="product-card__variants-label"><?php echo $parameter->name?>:</div>
        <div class="product-card__sizes">

          <offers-list-component :offers-list='<?=json_encode($offers)?>' inline-template>
            <ul class="product-card__variants-list">
              <li class="item js-radio"
                  v-bind:class="getClass(offer)"
                  v-bind:data-size="offer.text"
                  v-for="offer in offersList"
                  @click="click(offer)">
                <label class="radio js-radio">
                  <input type="radio" name="product-color">{{offer.text}}
                </label>
              </li>
            </ul>
          </offers-list-component>
        </div>
      </div>
    <?php }?>

  <?php } ?>

  <?php //if( $model->value_in_pack > 1 ) {?>
    <?php $this->renderPartial('one/_calculator', $_data_);?>
  <?php //} else {?>
    <?php // $this->renderPartial('one/_price', $_data_);?>
  <?php //}?>

  <div class="product-card__controls">
    <?php echo $this->basket->ui->buttonAdd($model,
      array('Добавить в корзину', 'Перейти в корзину'),
      array(
        'class' => 'js-cart-basket-button product-card__buy-btn',
        'href' => $this->createUrl('order/firstStep'),
      ),
      \argilla\collection\ui\BasketUI::BT_ADD_ALWAYS
    )?>

    <?php echo $this->basket->ui->getFastOrderUI()->button($model, 'Купить в один клик', ['class' => 'product-card__fast-order-link'], [
      'name' => $model->getName(),
      'url' => $model->getUrl(),
      'img' => $model->image->pre,
      'price' => PriceHelper::price($model->getPrice(), ' руб.'),
      'articul' => $model->getArticul() ? '<div class="fast-order-popup__product-article">Арт. '.$model->getArticul().'</div>' : ''
    ])?>
  </div>

  <?php $this->renderPartial('one/_buy_with_popup', $_data_);?>

  <div class="product-card__order-disclaimer">
    <div class="product-card__order-disclaimer-text">
      После заказа товара менеджер магазина проверит наличие товара у&nbsp;поставщика.
    </div>
  </div>
</div>
