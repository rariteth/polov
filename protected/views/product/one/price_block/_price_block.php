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

              <?php if( $model->isAvailable() && $model->isSetOffers(false) ) {?>
                <div class="product-card--sizes js-size-toggler">
                  <?php foreach($model->getOffers(false) as $offer) { ?>
                    <?php if( empty($offer->getShortName()) ) continue;?>
                    <?php $cssClass = $offer->isNotAvailable() ? 'size gray disabled' : 'size';?>
                    <?php echo ViewHelper::getOfferElement($offer, ['class' => $cssClass], '<span class="bb">'.$offer->getShortNamePart(1).' <span class="nn s12">'.$offer->getShortNamePart(2, 'рост ').'</span></span>');?>
                  <?php } ?>
                </div>
              <?php }?>

              <?php // <div class="s14 mm product-card--active-size"></div> ?>

              <div class="text-center normal-m js-not-available-block" style="display: <?php  echo $model->isNotAvailable() ? 'block' : 'none'?>">
                <div class="btn gray-btn p20btn h33btn static-btn s14">Нет в наличии</div>
              </div>

              <div class="product-card--buttons js-wait-incoming-block" style="display: <?php echo $model->isNotAvailable() ? 'block' : 'none'?>">
                <a class="btn green-contour-btn h36btn wide-btn s19 one-click-btn js-overlay" href="#wait-incoming-popup"><span>Сообщить о поступлении</span></a>
              </div>

              <div class="product-card--buttons group js-card-buttons-block">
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

              <script type="text/javascript">
                //<![CDATA[
                document.addEventListener('DOMContentLoaded', function() {
                  $(function () {
                    $('.js-size-toggler .size').on('click', function() {
                      $('.js-card-buttons-block .to-basket').data($(this).data());

                      if( $(this).hasClass('disabled') ) {
                        $('.js-card-buttons-block').hide();
                        $('.js-not-available-block').show();
                        $('.js-wait-incoming-block').show();
                      }
                      else {
                        $('.js-card-buttons-block').show();
                        $('.js-not-available-block').hide();
                        $('.js-wait-incoming-block').hide();
                      }

                      // Собщить о поступлении
                      if( $('#WaitIncoming_offer_id').length > 0 )
                        $('#WaitIncoming_offer_id').val($(this).data('id'));
                    });

                    $('.availability-popup').on('click', '.avail', function() {
                      $.overlayLoader(false, $(this).closest('.popup'));
                    });
                  });
                });
                //]]>
              </script>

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
                <?php $this->renderPartial('one/price_block/_select_size_for_shop', $_data_);?>
              </div>
            <?php }?>
          </div>

          <div class="popup" id="wait-incoming-popup">
            <span class="popup--close js-popup-close"></span>
            <div class="uppercase bb normal-m">Сообщить о поступлении</div>
            <div class="s12 normal-m">
              <?php echo $this->textBlockRegister('Текст в попапе сообщить о поступлении');?>
            </div>
            <?php echo $this->getWaitIncomingForm()->render();?>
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