<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<div class="product-card--main-info tabs js-tabs">
  <?php if( $model->isAvailable() ) {?>
    <ul class="tabs-nav">
      <li><a href="#sizes-tab-1">Куплю с доставкой</a></li>
      <li><a href="#sizes-tab-2">Заберу в магазине</a></li>
    </ul>
  <?php }?>

  <div class="inner">
    <div class="product-card--main-info-top">
      <div class="product-card--price-block half-m">
        <?php if( $economy = PriceHelper::getEconomyPercent($model->getPriceOld(), $model->getPrice()) ) { ?>
          <div class="discount half-m">
            <div class="discount-percent"><?php echo $economy?>%</div>
            <div class="old-price"><?php echo PriceHelper::price($model->getPriceOld(), ' руб.')?></div>
            <div class="economy">экономия <?php echo PriceHelper::price($model->getPriceOld() - $model->getPrice(), 'руб.')?></div>
          </div>
        <?php } ?>
        <div class="group">
          <div class="price-wrapper text-center">
            <div class="price">
              <?php echo PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>')?>
            </div>

            <?php $this->renderPartial('one/price_block/_gifts', $_data_);?>
          </div>
        </div>
      </div>

      <?php $this->renderPartial('one/price_block/_available_table', $_data_);?>
      <div class="normal-m">
        <?php $this->renderPartial('one/price_block/_size_table', $_data_);?>

          <div class="tabs-content">
            <div class="tabs-panel" id="sizes-tab-1" style="display: block">

              <?php $this->renderPartial('one/price_block/_select_size_for_delivery', $_data_);?>

              <?php // <div class="s14 mm product-card--active-size"></div> ?>

              <?php if( $model->isNotAvailable() ) {?>
                <div class="text-center normal-m">
                  <div class="btn gray-btn p20btn h33btn static-btn s14">Нет в наличии</div>
                </div>
              <?php }?>

              <div class="product-card--buttons group">
                <div class="extended-m">
                  <div class="group">
                    <?php echo ViewHelper::getCardBasketButton($model, array(
                      'class' => 'btn green-btn h70btn wide-btn s36 light buy-btn js-card-basket-button',
                      'href' => $this->createUrl('order/firstStep'),
                      'data-action-no-valid' => '$(".product-card--active-size").text("Выберите размер");'
                    ))?>

                    <?php if( $model->isAvailable() ) {?>
                      <?php echo ViewHelper::getFastOrderButton($model, array('class' => 'btn green-contour-btn h36btn wide-btn s19 one-click-btn'), '<span>Купить<br class="only-mobile" /> в 1 клик</span>');?>
                    <?php }?>
                  </div>

                  <?php $this->renderPartial('one/price_block/_credit', $_data_);?>
                </div>

                <?php /* if( $model->getUserRemainderList() ) { ?>
                  <a href="#availability-popup" class="js-overlay green s18">Хочу забрать в магазине!</a>
                <?php } */ ?>
              </div>

              <?php if( $model->isAvailable() ) {?>
                <div class="product-card--main-info-bottom">
                  <div class="product-card--delivery-block">
                    <div class="product-card--delivery-inner mobile-toggler js-mobile-toggler collapsed">
                      <div class="mobile-toggler--caption only-mobile delivery-toggler">Информация о доставке</div>
                      <?php echo $model->partition->text_delivery_card?>
                    </div>
                  </div>
                </div>
              <?php }?>
            </div>

            <?php if( $model->isAvailable() ) {?>
              <div class="tabs-panel" id="sizes-tab-2">
                <?php $this->renderPartial('one/_shop_available', $_data_);?>
              </div>
            <?php }?>
          </div>
      </div>
    </div>
  </div>

  <?php if( $text = $this->textBlockRegister('Видели товар дешевле?', '') ) {?>
    <div class="find-cheaper-block not-mobile">
      <?php echo $text;?>
    </div>
  <?php }?>
</div>