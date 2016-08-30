<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $colorsDataProvider
 * @var array $_data_
 * @var Product $product
 */
?>

<div class="product-card--main-info tabs js-tabs">
  <ul class="tabs-nav">
    <li><a href="#sizes-tab-1">Куплю с доставкой</a></li>
    <li><a href="#sizes-tab-2">Заберу в магазине</a></li>
  </ul>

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
            <?php if ( $model->getGifts() ) { ?>
              <a href="#gift-popup" class="green s14 bb gift-link js-gift-link">+ подарок на <?php echo PriceHelper::price($model->getGiftPrice(), ' руб.');?></a>
              <div class="gift-popup" id="gift-popup">
                <span class="popup--close js-gift-popup-close"></span>

                <?php foreach($model->getGifts() as $product) {?>
                  <div class="gift">
                    <div class="gift--image-block">
                      <?php if( $product->articul ) {?>
                        <div class="gift--article">арт. <?php echo $product->articul;?></div>
                      <?php }?>
                      <?php if( $product->image ) {?>
                        <a href="<?php echo $product->getUrl();?>"><img src="<?php echo $product->image->pre;?>" alt="" /></a>
                      <?php }?>
                    </div>
                    <div class="gift--info">
                      <div class="gift--caption">
                        <a href="<?php echo $product->getUrl();?>"><?php echo $product->getHeader();?></a>
                      </div>
                      <div class="gift--price"><span><?php echo PriceHelper::price($product->getPrice());?></span> руб.</div>
                      <div class="s20 bb">Бесплатно</div>
                    </div>
                  </div>
                <?php }?>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <?php if( $model->getUserRemainderList() ) { ?>
        <div class="normal-m s14">
          <div class="popup availability-popup" id="availability-popup">
            <span class="popup--close js-popup-close"></span>

            <div class="popup--caption">
              Наличие <span class="uppercase"><?php echo $model->getHeader();?></span> в магазинах Sportiv
            </div>

            <table class="availability-table">
              <tr class="product-card--sizes">
                <th></th>
                <?php foreach($model->getUserRemainderList()->getOffers() as $offer) {?>
                  <th>
                    <?php echo $offer->getShortName();?>
                    <?php /*
                      <span class="size" data-name="18.5 (173 - 181)" data-id="169504" data-type="product_offer"><span class="bb">18.5 <span class="nn s12">(рост 173 - 181)</span></span></span>
                    */?>
                  </th>
                <?php }?>
              </tr>
              <?php foreach($model->getUserRemainderList()->getWarehouses() as $warehouse) {?>
              <tr>
                <td class="shop-name eshop">
                  <?php echo $warehouse->getSiteName();?>
                </td>
                <?php foreach($model->getUserRemainderList()->getOffers() as $offer) {?>
                  <td><?php if( $model->getUserRemainderList()->isAvailable($warehouse, $offer) ) {?><span class="avail"></span><?php }?></td>
                <?php }?>
              </tr>
              <?php }?>
              <?php /*
              <tr>
                <td class="shop-name">
                  Магазин Sportiv<br />
                  на Орджоникидзе, д. 11, стр. 2
                </td>
                <td></td>
                <td></td>
                <td><span class="avail"></span></td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
              <tr>
                <td class="shop-name">
                  Магазин Sportiv<br />
                  на Ленинском проспекте, д. 11, стр. 2
                </td>
                <td></td>
                <td><span class="avail"></span></td>
                <td><span class="avail"></span></td>
                <td></td>
                <td><span class="avail"></span></td>
                <td></td>
              </tr>
              <tr>
                <td class="shop-name">
                  Магазин Sportiv в Воронеже
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td><span class="avail"></span></td>
                <td></td>
              </tr>
              <tr>
                <td class="shop-name stock">
                  Склад Sportiv<br />
                  на Варшавском шоссе
                </td>
                <td></td>
                <td><span class="avail"></span></td>
                <td></td>
                <td></td>
                <td><span class="avail"></span></td>
                <td></td>
              </tr>
            */ ?>
            </table>
          </div>
        </div>
      <?php  }?>

      <?php if( $model->dump && $model->isSetOffers(false) ) {?>
        <div class="normal-m">
          <div class="group product-card--centered-group">
            <div class="product-card--sizes-label light m5">Выберите <a href="#size-table" class="js-overlay s14">размер<?php ViewHelper::echoIfNotEmpty($model->isBike(), ' рамы') ?></a>:</div>
            <div id="size-table" class="popup">
              <span class="popup--close js-popup-close"></span>
              <div class="h2 m15">Таблица размеров</div>
              <div><?php echo $this->textBlock('size_table');?></div>
            </div>
          </div>
          <?php if( $model->isSetOffers(false) ) {?>
            <div class="tabs-content">
              <div class="tabs-panel" id="sizes-tab-1" style="display: block">
                <div class="product-card--sizes js-size-toggler">
                  <?php foreach($model->getOffers() as $offer) { ?>
                    <?php if( empty($offer->getShortName()) ) continue;?>
                    <?php echo ViewHelper::getOfferElement($offer, array('class' => 'size js-offer-element'), '<span class="bb">'.$offer->getShortNamePart(1).' <span class="nn s12">'.$offer->getShortNamePart(2, 'рост ').'</span></span>');?>
                  <?php } ?>
                </div>

                <?php // <div class="s14 mm product-card--active-size"></div> ?>

                <?php if( $model->dump == ProductDump::NOT_AVAILABLE ) {?>
                  <div class="text-center normal-m">
                    <div class="btn gray-btn p20btn h33btn static-btn s14">Нет в наличии</div>
                  </div>
                <?php }?>


                <div class="product-card--buttons group">
                  <div class="extended-m">
                    <div class="group">
                      <?php echo ViewHelper::getCardBasketButton($model, array(
                        'class' => 'btn green-btn h70btn wide-btn s36 light buy-btn',
                        'href' => $this->createUrl('order/firstStep'),
                        'data-action-no-valid' => '$(".product-card--active-size").text("Выберите размер");'
                      ))?>

                      <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
                        <?php echo ViewHelper::getFastOrderButton($model, array('class' => 'btn green-contour-btn h36btn wide-btn s19 one-click-btn'), '<span>Купить<br class="only-mobile" /> в 1 клик</span>');?>
                      <?php }?>
                    </div>

                    <div class="product-card--credit-block">
                      <div class="group credit-info text-center">
                        <div class="item one-item">
                          <?php if( $model->isCreditAvailable() ) { ?>
                            <div class="btn credit-btn css-tooltip" data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк."><span class="inner">Кредит</span><span class="min-price"><?php echo PriceHelper::price($model->getCreditPrice(), ' руб.', '')?></span></div>
                          <?php } ?>
                        </div>

                          <?php /* ?>
                            <div class="item r-main">
                              <div class="item--icon">
                                <span><img src="/i/card-icon-instalments.png" alt="" /></span>
                              </div>
                              <div class="item--text">
                                <a href="">Рассрочка</a> от 10 000 руб.
                              </div>
                            </div>
                              <?php */ ?>
                      </div>
                    </div>
                  </div>

                  <?php /* if( $model->getUserRemainderList() ) { ?>
                    <a href="#availability-popup" class="js-overlay green s18">Хочу забрать в магазине!</a>
                  <?php } */ ?>
                </div>

                <div class="product-card--main-info-bottom">
                  <div class="product-card--delivery-block">
                    <div class="product-card--delivery-inner mobile-toggler js-mobile-toggler collapsed">
                      <div class="mobile-toggler--caption only-mobile delivery-toggler">Информация о доставке</div>
                      <?php echo $model->partition->text_delivery_card?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="tabs-panel" id="sizes-tab-2">
                <table class="product-card--sizes table-view js-size-toggler">
                  <tr>
                    <th>Рама</th>
                    <th>Рост</th>
                    <th>Наличие</th>
                    <th class="extra">Самовывоз</th>
                    <th></th>
                  </tr>
                  <tr>
                    <td class="bb">24"</td>
                    <td>(197-207 см)</td>
                    <td><a href="#availability-popup" class="js-overlay">в 4-х магазинах</a></td>
                    <td class="text-center extra"><span class="icon-yes"></span></td>
                    <td><span class="size"></span></td>
                  </tr>
                  <tr>
                    <td class="bb">22"</td>
                    <td>(185-200 см)</td>
                    <td><a href="#availability-popup" class="js-overlay">в 2-х магазинах</a></td>
                    <td class="text-center extra"><span class="icon-yes"></span></td>
                    <td><span class="size"></span></td>
                  </tr>
                  <tr>
                    <td class="bb">20"</td>
                    <td>(175-190 см)</td>
                    <td>Нет в наличии</td>
                    <td class="text-center extra"><span class="icon-no"></span></td>
                    <td><span class="size disabled"></span></td>
                  </tr>
                  <tr>
                    <td class="bb">18"</td>
                    <td>(165-180 см)</td>
                    <td>Нет в наличии</td>
                    <td class="text-center extra"><span class="icon-no"></span></td>
                    <td><span class="size disabled"></span></td>
                  </tr>
                  <tr>
                    <td class="bb">17"</td>
                    <td>(155-170 см)</td>
                    <td><a href="#availability-popup" class="js-overlay">в 4-х магазинах</a></td>
                    <td class="text-center extra"><span class="icon-yes"></span></td>
                    <td><span class="size"></span></td>
                  </tr>
                  <tr>
                    <td class="bb">16"</td>
                    <td>(145-160 см)</td>
                    <td><a href="#availability-popup" class="js-overlay">в 4-х магазинах</a></td>
                    <td class="text-center extra"><span class="icon-yes"></span></td>
                    <td><span class="size"></span></td>
                  </tr>
                </table>

                <div class="avail-buttons">
                  <div class="product-card--buttons group half-m">
                    <a class="btn blue-btn h70btn wide-btn s34 light not-empty-validation to-basket" href="#" data-action-no-valid="$(&quot;.product-card--active-size&quot;).text(&quot;Выберите размер&quot;);" data-not-added-text="Забронировать" data-added-text="Забронировано">Забронировать*</a>
                  </div>
                  <div class="product-card--buttons wide s12">
                    <span class="blue s30 reserv-hint">*</span> Бронь снимается через 20 минут после назначенного времени
                  </div>
                </div>

                <div class="not-avail-buttons" style="display: none">
                  <div class="product-card--buttons group half-m">
                    <a class="btn blue-btn h70btn wide-btn s20 light not-empty-validation to-basket" href="#" data-action-no-valid="$(&quot;.product-card--active-size&quot;).text(&quot;Выберите размер&quot;);">Сообщить о поступлении</a>
                  </div>
                </div>
              </div>
            </div>
          <?php }?>
        </div>
      <?php }?>

      <script type="text/javascript">
        //<![CDATA[
        document.addEventListener('DOMContentLoaded', function() {
          $(function () {
            $('.js-size-toggler .size').on('click', function() {
              $('.product-card--buttons .to-basket').data($(this).data());
            });

            $('.availability-popup').on('click', '.avail', function() {
              $.overlayLoader(false, $(this).closest('.popup'));
            });
          });
        });
        //]]>
      </script>

    </div>
  </div>

  <div class="find-cheaper-block not-mobile">
    <div class="s14 bb">Видели товар дешевле?</div>

    <div class="s12">
      Отправьте ссылку на данный товар. У конкурента будет цена ниже &mdash; вернем разницу!
      Промокод будет отправлен на телефон и e-mail.
    </div>

    <a href="" class="s14">Правила</a>
  </div>
</div>