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
      <?php if(!$model->status_call) { ?>
      <li><a href="#sizes-tab-2">Заберу в магазине</a></li>
      <?php } ?>
    </ul>
  <?php }?>

  <div class="inner">
    <div class="product-card--main-info-top">
      <div class="product-card--price-block half-m">
        <?php if( $economy = PriceHelper::getEconomyPercent($model->getPriceOld(), $model->getPrice()) ) { ?>
          <div class="discount half-m">
            <div class="discount-percent"><?php echo $economy?>%</div>
            <div class="old-price"><?php echo PriceHelper::price($model->getPriceOld(), ' руб.')?></div>
            <div class="economy">скидка <?php echo PriceHelper::price($model->getPriceOld() - $model->getPrice(), 'руб.')?></div>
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
                    <?php $cssClass = $offer->isNotAvailable() ? 'size gray disabled' : 'size allowedBuy';?>
                    <?php $buttonText = '<span class="bb">'.$offer->getShortNamePart(1).' <span class="nn s12">'.$offer->getShortNamePart(2, 'рост ').'</span>'.(SportivHelper::allowedShowSizeNoticeForOffer($model, $offer) ? '<span class="s19">*</span>' : '').'</span>'?>
                    <?php echo ViewHelper::getOfferElement($offer, ['class' => $cssClass], $buttonText);?>
                  <?php } ?>
                </div>

                <?php if( SportivHelper::allowedShowSizeNotice($model) ) {?>
                  <div class="s12 m20">
                    <span class="s19 bb">*</span> Ростовка указана ориентировочно,<br>уточняйте размер у менеджера по телефону.
                  </div>
                <?php }?>
              <?php }?>

              <?php // <div class="s14 mm product-card--active-size"></div> ?>

              <div class="text-center normal-m js-not-available-block" style="display: <?php  echo $model->isNotAvailable() ? 'block' : 'none'?>">
                <div class="btn gray-btn p20btn h33btn static-btn s14">Нет в наличии</div>
              </div>

              <div class="product-card--buttons js-wait-incoming-block text-center" style="display: none;">
                <a class="btn green-contour-btn h36btn wide-btn s19 one-click-btn js-overlay" href="#wait-incoming-popup" style="float: none"><span>Сообщить о поступлении</span></a>
              </div>

              <div class="product-card--buttons group js-card-buttons-block">
                <div class="extended-m">
                  <div class="group">
                    <?php echo ViewHelper::getCardBasketButton($model, array(
                      'class' => 'btn green-btn h70btn wide-btn s36 light buy-btn js-card-basket-button',
                      'href' => $this->createUrl('order/firstStep'),
                    )) ?>
                    <?php if( $model->isAvailable() ) {?>
                      <?php echo ViewHelper::getFastOrderButton($model, array('class' => 'btn green-contour-btn h36btn wide-btn s19 one-click-btn'), '<span>Купить<br class="only-mobile" /> в 1 клик</span>');?>
                    <?php }?>
                  </div>

                  <?php if($model->isAvailable()) { ?>
                    <?php $this->renderPartial('one/price_block/_purchase_options', $_data_) ?>
                  <?php } ?>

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

                      <div class="mobile-toggler--body">


                        <?php
                        // Временно отключена информация о доставе в реигоны refs #38080
                        if( Yii::app()->location->isMoscow() || Yii::app()->location->isMoscowRegion() ) { ?>
                        <div class="item">
                          <div class="item--icon">
                            <span><img alt="" src="/i/card-icon-delivery.png"></span>
                          </div>
                          <div class="item--text">
                            <?php if( Yii::app()->location->isMoscow() || Yii::app()->location->isMoscowRegion() ) { ?>
                              Доставка по Москве
                              <?php $commonInfo = SportivHelper::getDeliveryInfo($model)?>
                              <span class="green"><?php echo $commonInfo['time']?>
                                <span class="bb"><?php echo $model->getDelivery()->isFree() ? 'Бесплатно' : PriceHelper::price($model->getDelivery()->getSum(), ' руб.');?></span>
                              </span>
                              <a href="#deiveri-time" class="js-overlay question-tooltip"></a>
                              <div id="deiveri-time" class="popup">
                                <span class="popup--close js-popup-close"></span><br/>
                                <?php SportivHelper::renderDeliveryInfo($model)?>
                              </div>
                              <?php if( Yii::app()->location->isMoscowRegion() ) {?>
                                <br/><span class="green"> за МКАД + 20 руб за км</span>
                              <?php }?>
                            <?php } else { ?>
                              <a href="#delivery-calc-popup"
                                 data-ajax-type="GET"
                                 data-ajax-url="<?php echo Yii::app()->createUrl('delivery/calc') ?>"
                                 data-ajax-params="productId=<?php echo $model->id ?>"
                                 class="js-ajax-overlay">
                                Узнать стоимость доставки
                              </a>
                            <?php } ?>
                          </div>
                        </div>
                        <?php
                          // Временно отключена информация о доставе в реигоны refs #38080
                          } ?>
                        <?php if( ($model->isBike() && !$model->special_price) || !$model->isBike() ) echo $model->partition->text_delivery_card?>
                        <?php /*
                        <div class="item">
                          <div class="item--icon">
                            <span><img alt="" src="/i/card-icon-delivery-cost.png"></span>
                          </div>
                          <div class="item--text">Стоимость доставки по России:<br>
                          <a href="/actions/skidka-do-3000-rubley-na-dostavku-po-rossii/" target="blank">бесплатно или со скидкой до 1 сентября!</a></div>
                        </div>
                        */ ?>

                        <?php if(!Yii::app()->location->isMoscow() && !Yii::app()->location->isMoscowRegion() && $model->isBike()) { ?>
                          <?php echo $this->textBlockRegister('Текст в карточке как упакован и как собрать велосипед', '');?>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
              <?php }?>
            </div>

            <?php if( $model->isAvailable() && !$model->status_call ) {?>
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

  <?php if( $model->found_cheaper ) {?>
    <div class="find-cheaper-block not-mobile">
      <?php echo $this->textBlockRegister('Видели товар дешевле?', '');?>
    </div>
  <?php }?>
</div>