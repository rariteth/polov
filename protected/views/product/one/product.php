<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var argilla\ext\onTime\DeliveryInformation $deliveryInformation
 * @var StatisticService $statistic
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="product-card--caption">
    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1'))?>
    <?php Yii::app()->meta->registerVar('цена', $model->getPrice().' руб.');?>
  </div>

  <div class="wrapper">
    <div class="product-card--article">Арт. <?php echo $model->getArticul(); ?></div>

    <div class="product-card--content">
      <div class="product-card--gallery-column">
        <?php $this->renderPartial('one/_gallery', $_data_)?>
        <?php /*
        <?php if( $model->action ) { ?>
          <span class="icon icon_discount" title="Акция"></span>
        <?php } ?>
        <?php if( $model->spec ) { ?>
          <span class="icon icon_leader" title="Хит продаж"></span>
        <?php } ?>
        <?php if( $model->novelty ) { ?>
          <span class="icon icon_new" title="Новинка"></span>
        <?php } ?>
        <?php if( $model->free_delivery ) { ?>
          <span class="icon icon_free-delivery" title="Бесплатная доставка"></span>
        <?php } ?>
        <?php if( $model->discount ) { ?>
          <span class="icon icon_best-price" title="Лучшая цена"></span>
        <?php } ?>
        */ ?>
        <div class="product-card--sharing">
          Поделиться
          <div class="ya-share2" data-services="facebook,vkontakte,odnoklassniki,twitter" data-bare></div>
        </div>
      </div>

      <div class="product-card--info-column">
        <div class="product-card--primary-info-group">
          <?php $offers = $model->getOffersWithParameter(false) ?>
          <div class="product-card--row" id="js-card-price-app"  data-default-offer='<?=$model->getBasketObjectJson()?>' data-target-button=".js-cart-basket-button">
            <div class="product-card--group product-card--group_avail-group">
              <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
                <div class="product-card--avail">Под заказ</div>
              <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
                <div class="product-card--avail">Под заказ</div>
              <?php } else { ?>
                <div class="product-card--avail">В наличии на складе</div>
              <?php }?>


              <?php $this->renderPartial('one/_offers', $_data_);?>


              <div class="product-card--price">

                  <price-component :price="this.offer.price" :old-price="this.offer.oldPrice" inline-template>
                    <div class="product-card__price-group">
                      <div class="product-card__old-price" v-if="oldPrice">
                        <span v-html="oldPriceFormatted"></span>
                        <div class="product-card__discount" v-html="economyPercentFormatted"></div>
                      </div>
                      <div class="product-card__price" v-html="priceFormatted"><?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>');?></div>
                    </div>
                  </price-component>



                <?php echo $this->favorite->ui->buttonAdd($model, 'избранное', array('class' => 'product-card--fav-btn-inline'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE) ?>
              </div>
            </div>

            <div class="product-card--group product-card--group_params-group">
              <?php if( !empty($model->collection) && !empty($model->collection->delivery_time) ) {?>
                <div class="product-card--terms">Срок поставки: <?php echo $model->collection->delivery_time;?></div>
              <?php }?>
            </div>
          </div>

          <div class="product-card--row product-card--row_buy-block">
              <div class="product-card--buttons-group">

                <?php //if( $model->dump != ProductDump::NOT_AVAILABLE && $model->getPrice() > 0 ) {?>
                  <?php
                    echo $this->basket->ui->buttonAdd($model,
                        array('Купить', 'В корзину'),
                        array(
                            'class' => 'product-card--buy-btn',
                            'href' => $this->createUrl('order/firstStep'),
                        ),
                        \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
                    );
                    ?>
                  <div class="text-center">
                    <?php echo $this->basket->ui->getFastOrderUI()->button($model, 'Купить в 1 клик', ['class' => 'product-card--fast-order-link'], [
                        'name' => $model->getName(),
                        'url' => $model->getUrl(),
                        'img' => $model->image->pre
                    ])?>
                  </div>
                <?php //} ?>
              </div>

            <?php //if( $model->dump != ProductDump::NOT_AVAILABLE && $model->getPrice() > 0 ) {?>
              <div class="product-card--spinner spinner js-spinner">
                <button class="spinner-down js-spinner-down">–</button>
                <?php echo $this->basket->ui->inputAmountButtonAdd('.product-card--buy-btn', ['class' => 'inp', 'id' => 'number_of_rolls']);?>
                <button class="spinner-up js-spinner-up">+</button>
               </div>
            <?php //}?>

          </div>

          <?php echo $this->textBlockRegister('delivery_and_payment_in_card', '', null);?>
        </div>

        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard(), 'model' => $model))?>
      </div>
    </div>
  </div>
</div>

