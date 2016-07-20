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
  <?php /*
  <ul class="tabs-nav">
    <li><a href="#sizes-tab-1">Магазин</a></li>
    <li><a href="#sizes-tab-2">Склад (самовывоз)</a></li>
  </ul>
  */?>

  <div class="inner">
    <div class="product-card--main-info-top">
      <div class="product-card--price-block half-m">
        <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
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
            <?php if ( false ) { // тут нужна проверка, идет ли подарок в комплекте ?>
              <a href="" class="green s14 bb gift-link">+ подарок на 2 000 руб.</a>
            <?php } ?>
          </div>
        </div>
      </div>
      <?php if( $model->isMoreOneOffer() ) {?>
        <div class="extended-m">
          <div class="product-card--sizes-label light m5">Выберите размер рамы:</div>
          <div class="tabs-content">
            <div class="tabs-panel" id="sizes-tab-1">
              <div class="product-card--sizes js-size-toggler">
                <?php foreach($model->getOffers() as $offer) { ?>
                  <?php if( empty($offer->getShortName()) ) continue;?>


                  <?php echo ViewHelper::getOfferElement($offer, array('class' => 'size js-offer-element'), '<span class="bb">'.$offer->getShortNamePart(1).' <span class="nn s12">'.$offer->getShortNamePart(2, 'рост ').'</span></span>');?>
                <?php } ?>
              </div>
              <div class="s14 mm product-card--active-size"></div>
            </div>

            <?php /*
            <div class="tabs-panel" id="sizes-tab-2">
              <div class="product-card--sizes js-size-toggler">
                <span class="size"><span class="bb">24""</span> (197-207 см)</span>
                <span class="size"><span class="bb">22""</span> (185-200 см)</span>
                <span class="size"><span class="bb">20""</span> (175-190 см)</span>
                <span class="size"><span class="bb">18""</span> (165-180 см)</span>
              </div>
              <div class="s14 mm product-card--active-size">Выбрана рама: 17" для роста 155-170 см</div>
            </div>
            */?>
          </div>
        </div>
      <?php }?>

      <script type="text/javascript">
        //<![CDATA[
        document.addEventListener('DOMContentLoaded', function() {
          $(function () {
            $('.js-size-toggler .size').on('click', function() {
              $('.product-card--buttons .to-basket').data($(this).data());
            });
          });
        });
        //]]>
      </script>


      <?php if( $model->dump == ProductDump::NOT_AVAILABLE ) {?>
        <div class="text-center normal-m">
          <div class="btn gray-btn p20btn h33btn static-btn">Нет в наличии</div>
        </div>
      <?php }?>


      <div class="product-card--buttons group">
          <?php echo ViewHelper::getCardBasketButton($model, array(
            'class' => 'btn green-btn h70btn wide-btn s36 light buy-btn',
            'href' => $this->createUrl('order/firstStep'),
            'data-action-no-valid' => '$(".product-card--active-size").text("Выберите размер");'
          ))?>

          <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
            <?php echo ViewHelper::getFastOrderButton($model, array('class' => 'btn green-contour-btn h36btn wide-btn s19 one-click-btn'), '<span>Купить<br class="only-mobile" /> в 1 клик</span>');?>
          <?php }?>
      </div>
    </div>

    <div class="product-card--main-info-bottom">
      <div class="product-card--delivery-block">
        <div class="group credit-info">
          <div class="item l-main">
            <?php if( $model->isCreditAvailable() ) { ?>
              <div class="item--icon">
                <span><img src="/i/card-icon-credit.png" alt="" /></span>
              </div>
              <div class="item--text">
                <a href="#" class="css-tooltip" data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк.">Кредит</a> от <?php echo PriceHelper::price($model->getCreditPrice(), ' руб.', '')?>
              </div>
            <?php } ?>
          </div>

          <div class="item r-main">
            <?php /* ?>
                <div class="item--icon">
                  <span><img src="/i/card-icon-instalments.png" alt="" /></span>
                </div>
                <div class="item--text">
                  <a href="">Рассрочка</a> от 10 000 руб.
                </div>
                <?php */ ?>
          </div>
        </div>

        <div class="product-card--delivery-inner mobile-toggler js-mobile-toggler collapsed">
          <div class="mobile-toggler--caption only-mobile delivery-toggler">Информация о доставке</div>
          <div class="mobile-toggler--body">
            <div class="item">
              <div class="item--icon">
                <span><img src="/i/card-icon-delivery.png" alt="" /></span>
              </div>
              <div class="item--text">
                Бесплатная доставка в пределах МКАД: <a href="">завтра</a><br />
                <a href="">За МКАД или в регионы</a>
              </div>
            </div>

            <div class="item">
              <div class="item--icon">
                <span><img src="/i/card-icon-gift.png" alt="" /></span>
              </div>
              <div class="item--text">
                <a href="">АКЦИЯ</a> Оплати доставку и получи полезный подарок!
              </div>
            </div>

            <div class="item">
              <div class="item--icon">
                <span><img src="/i/card-icon-delivery-cost.png" alt="" /></span>
              </div>
              <div class="item--text">
                Стоимость доставки по России:<br />
                <a href="">бесплатно или со скидкой до 29 февраля!</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>