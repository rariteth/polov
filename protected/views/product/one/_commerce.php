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

  <price-component :price="this.offer.price" :old-price="this.offer.oldPrice" currency-suffix=" руб." inline-template>
    <div class="product-card__price-block">
      <table class="product-card__price-layout">
        <tr>
          <th>Цена за 1 м2:</th>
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
          <td><input type="text" class="inp" value="2.23"> <span class="unit">м&sup2;</span></td>
        </tr>
        <tr class="mobile-column">
          <th>Нужно использовать:</th>
          <td>
            <div class="spinner js-spinner">
              <button class="spinner__control spinner__control--down js-spinner-down"></button>
              <input type="text" class="inp" value="1">
              <button class="spinner__control spinner__control--up js-spinner-up"></button>
              <span class="spinner__units">уп. (2.23) м2</span>
            </div>
            <span class="unit only-small-mobile">уп. (2.23) м2</span>
          </td>
        </tr>
        <tr class="product-card__price-amount mobile-column">
          <th>В одной упаковке: <span> 2.23 м&sup2;</span></th>
          <td>
            <span class="select-container text-select">
              <select class="js-init-later">
                <option>без запаса</option>
                <option>с запасом</option>
              </select>
            </span>
            <i class="text-hint">
              <div class="text-hint__content">
                <div class="text-container">
                  <p>Lorem ipsum dolor sit amet, consectetur, adipisicing elit. In autem cupiditate similique, molestias quisquam, vero quasi nisi praesentium amet nemo sit doloremque ea alias reprehenderit modi incidunt est ipsa aliquid?</p>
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
      'img' => $model->image->pre
    ])?>
  </div>

  <div class="product-card__order-disclaimer">
    <div class="product-card__order-disclaimer-text">
      После заказа товара менеджер магазина проверит наличие товара у&nbsp;поставщика.
    </div>
    <i class="text-hint">
      <div class="text-hint__content">
        <div class="text-container">
          <p>
            После того, как вы&nbsp;сделаете заказ в&nbsp;нашем магазине, мы&nbsp;проверим, достаточно&nbsp;ли товара на&nbsp;складе поставщика и&nbsp;свяжемся с&nbsp;вами.<br>
            Не&nbsp;волнуйтесь, мы&nbsp;всегда предложим альтернативу или сориентируем по&nbsp;сроку готовности вашего заказа, если по&nbsp;какой-то причине выбранного товара не&nbsp;окажется в&nbsp;наличии.
          </p>
          <p>
            Мы&nbsp;стремимся продавать по&nbsp;наиболее выгодной цене на&nbsp;рынке за&nbsp;счет прямого сотрудничества с&nbsp;поставщиками. К&nbsp;сожалению, не&nbsp;все из&nbsp;них могут в&nbsp;режиме online передавать нам остатки. Спасибо, что выбрали нас!
          </p>
        </div>
      </div>
    </i>
  </div>
</div>
