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

  <price-component :price="this.offer.price" :old-price="this.offer.oldPrice" :item-area="2.23" currency-suffix=" руб." inline-template>
    <div class="product-card__price-block">
      <?php if ($model->getArticul() != 2) {?>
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
            <td><input type="text" class="inp" value="2.23" v-model.number="area" @keyup="emptyAmountCheck"> <span class="unit">м&sup2;</span></td>
          </tr>
          <tr class="mobile-column">
            <th>Нужно использовать:</th>
            <td>
              <div class="spinner js-spinner">
                <button class="spinner__control spinner__control--down js-spinner-down"></button>
                <input type="text" class="inp" value="1" v-model.number="amount">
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
                <select class="js-init-later" v-model="reserve">
                  <option value="0" selected>без запаса</option>
                  <option value="0.05">с запасом 5%</option>
                  <option value="0.1">с запасом 10%</option>
                </select>
              </span>
              <i class="text-hint">
                <div class="text-hint__content text-hint__content--small">
                  <div class="text-container">
                    <p class="sb">Запас на подрезку</p>
                    <p class="nn">
                      5% При прямой укладке<br>
                      10% При Диагональной укладке
                    </p>
                    <p class="nn">
                      Рекомендуемый запас к&nbsp;чистой площади пола<br>
                      кратно пачке в&nbsp;большую сторону.
                    </p>
                  </div>
                </div>
              </i>
            </td>
          </tr>
        </table>
      <?php } else { ?>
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
      <?php } ?>
      <?php if ($model->getArticul() != 2) {?>
        <div class="product-card__minimal-offer">Мин. заказ 1,512м2. Предоплата.</div>
      <?php } else { ?>
        <div class="product-card__minimal-offer">Мин. заказ 10 тыс. руб. Предоплата.</div>
      <?php } ?>
      <?php if ($model->getArticul() != 2) {?>
        <div class="product-card__economy">
          Вы экономите: <span>1 699 руб.</span>
        </div>
      <?php } ?>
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

  <?php if ($model->getArticul() == 3) {?>
    <div class="product-card__related-block">
      <div class="product-card__related-block-caption">Мы думаем вам понадобится</div>
      <div class="product-card__related-block-text">
        Мы&nbsp;подобрали ряд сопутствующих товаров которые рекомендуем приобрести.<br>
        Пожалуйста ознакомьтесь со&nbsp;списком товаров.
      </div>
      <a class="product-card__related-block-link js-overlay" href="#related-popup">Вам может понадобиться</a>
    </div>
    <div class="popup related-popup" id="related-popup">
      <button class="popup__close js-close-popup"></button>
      <div class="popup__caption">Вам может понадобиться</div>
      <div class="vitrine">
        <div class="product">
          <a class="product__image" href="">
            <img src="/f/product-5.jpg" alt="">
          </a>
          <div class="product__icons action-icons">
            <div class="item item--gift"></div>
            <div class="item item--samples"></div>
            <div class="item item--spc"></div>
          </div>
          <div class="product__content">
            <div class="product__name">
              <a href="">Пробковая подложка в рулонах Wicanders, толщина 3 мм</a>
            </div>
          </div>
          <div class="product__controls">
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-4.jpg" data-fancybox></a>
            </div>
            <div class="product__price-container">
              <div class="product__price">
                <div class="old-price">2 999 руб.</div>
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /м&sup2;
              </div>
            </div>
            <div class="product__buy-block">
              <div class="spinner js-spinner">
                <button class="spinner__control spinner__control--down js-spinner-down"></button>
                <input type="text" class="inp" value="1">
                <button class="spinner__control spinner__control--up js-spinner-up"></button>
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
          </div>
        </div>
        <div class="product">
          <a class="product__image" href="">
            <img src="/f/product-6.jpg" alt="">
          </a>
          <div class="product__icons action-icons">
            <div class="item item--gift"></div>
            <div class="item item--samples"></div>
            <div class="item item--spc"></div>
          </div>
          <div class="product__content">
            <div class="product__name">
              <a href="">Чистящее средство для пола Bona Cleaner, 1 л</a>
            </div>
          </div>
          <div class="product__controls">
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-5.jpg" data-fancybox></a>
            </div>
            <div class="product__price-container">
              <div class="product__price">
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /штука
              </div>
            </div>
            <div class="product__buy-block">
              <div class="spinner js-spinner">
                <button class="spinner__control spinner__control--down js-spinner-down"></button>
                <input type="text" class="inp" value="1">
                <button class="spinner__control spinner__control--up js-spinner-up"></button>
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
          </div>
        </div>
        <div class="product">
          <a class="product__image" href="">
            <img src="/f/product-7.jpg" alt="">
          </a>
          <div class="product__icons action-icons">
            <div class="item item--gift"></div>
            <div class="item item--samples"></div>
            <div class="item item--spc"></div>
          </div>
          <div class="product__content">
            <div class="product__name">
              <a href="">Зубчатый шпатель для нанесения клея на плитку ПВХ, зубья 2х1,5 мм</a>
            </div>
          </div>
          <div class="product__controls">
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-6.jpg" data-fancybox></a>
            </div>
            <div class="product__price-container">
              <div class="product__price">
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /штука
              </div>
            </div>
            <div class="product__buy-block">
              <div class="spinner js-spinner">
                <button class="spinner__control spinner__control--down js-spinner-down"></button>
                <input type="text" class="inp" value="1">
                <button class="spinner__control spinner__control--up js-spinner-up"></button>
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
          </div>
        </div>
        <div class="product">
          <a class="product__image" href="">
            <img src="/f/product-8.jpg" alt="">
          </a>
          <div class="product__icons action-icons">
            <div class="item item--gift"></div>
            <div class="item item--samples"></div>
            <div class="item item--spc"></div>
          </div>
          <div class="product__content">
            <div class="product__name">
              <a href="">Масло для террас Terrassen-Ol для наружных работ</a>
            </div>
          </div>
          <div class="product__controls">
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-7.jpg" data-fancybox></a>
            </div>
            <div class="product__price-container">
              <div class="product__price">
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /штука
              </div>
            </div>
            <div class="product__buy-block">
              <div class="spinner js-spinner">
                <button class="spinner__control spinner__control--down js-spinner-down"></button>
                <input type="text" class="inp" value="1">
                <button class="spinner__control spinner__control--up js-spinner-up"></button>
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
          </div>
        </div>
      </div>
      <div class="related-popup__footer">
        <a class="related-popup__buy-button" href="">Добавить всё в корзину</a>
        <a class="related-popup__to-basket-button" href="<?php echo $this->createUrl('order/firstStep')?>">Перейти в корзину</a>
      </div>
    </div>
  <?php } ?>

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
