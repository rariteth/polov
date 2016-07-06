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

<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper level-1-paddings">
  <div class="product-card group normal-m">
    <div class="product-card--image-block js-gallery">
      <div class="group half-m">
        <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1 uppercase medium half-m'))?>

        <div class="s15">
          арт. 32323

          <div class="product--icons inline">
            <?php if( $model->novelty ) { ?>
              <span class="simple-icon new">new</span>
            <?php } ?>
            <?php if( $model->spec ) { ?>
              <span class="simple-icon leader">хит</span>
            <?php } ?>
            <?php if( $economy = PriceHelper::getEconomyPercent($model->getPriceOld(), $model->getPrice()) ) { ?>
              <span class="simple-icon sale">sale</span>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="product-card--main-image-container">
        <div class="product-card--features js-card-features" style="display: none">
          <a href="#features-popup" class="feature js-overlay"><img src="/f/images/feature-1.png" alt=""></a>
          <a href="#features-popup" class="feature js-overlay"><img src="/f/images/feature-2.png" alt=""></a>
          <a href="#features-popup" class="feature js-overlay"><img src="/f/images/feature-3.png" alt=""></a>
          <a href="#features-popup" class="feature js-overlay"><img src="/f/images/feature-4.png" alt=""></a>
          <a href="#features-popup" class="feature js-overlay"><img src="/f/images/feature-5.png" alt=""></a>
          <a href="#features-popup" class="feature js-overlay"><img src="/f/images/feature-6.png" alt=""></a>
        </div>

        <div class="popup product-features-popup" id="features-popup">
          <span class="popup--close js-popup-close"></span>

          <div class="popup--caption">
            <span>Важнейшие преимущества модели</span>
          </div>

          <div class="popup-features-container">
            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-1.png" alt="" />
              </div>
              <div class="feature--text">
                Прочная стальная рама была создана с учетом особенностей, благодаря которым женщины чувствуют себя в седле более уверенно и естественно.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-2.png" alt="" />
              </div>
              <div class="feature--text">
                Прочная стальная рама была создана с учетом особенностей, благодаря которым женщины чувствуют себя в седле более уверенно и естественно.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-3.png" alt="" />
              </div>
              <div class="feature--text">
                Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят для городских и пригородных условий.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-4.png" alt="" />
              </div>
              <div class="feature--text">
                Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят для городских и пригородных условий.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-5.png" alt="" />
              </div>
              <div class="feature--text">
                Тормоз задний ножной, 1-скоростной режим. Это добавляет велосипеду надежность и простоту в использовании.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-6.png" alt="" />
              </div>
              <div class="feature--text">
                Тормоз задний ножной, 1-скоростной режим. Это добавляет велосипеду надежность и простоту в использовании.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-7.png" alt="" />
              </div>
              <div class="feature--text">
                Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с регулируемым подъемом, благодаря чему велосипед имеет повышенную комфортабельность.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-8.png" alt="" />
              </div>
              <div class="feature--text">
                Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с регулируемым подъемом, благодаря чему велосипед имеет повышенную комфортабельность.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-9.png" alt="" />
              </div>
              <div class="feature--text">
                Модель оснащена длинными крыльями, подножкой, защитой цепи и педалями с отражателями.
              </div>
            </div>

            <div class="feature">
              <div class="feature--icon">
                <img src="/f/images/white-feature-10.png" alt="" />
              </div>
              <div class="feature--text">
                Модель оснащена длинными крыльями, подножкой, защитой цепи и педалями с отражателями.
              </div>
            </div>
          </div>
        </div>

        <?php if( $image = $model->getImage() ) { ?>
          <div class="product-card--main-image-wrapper">
            <a href="<?php echo $image?>" class="product-card--main-image js-gallery-item">
              <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="animate-image" />
            </a>

            <div class="js-card-features" style="display: none">
              <span class="feature-point js-feature-point" style="top: 38%; left: 81%">
                <span>
                  <span class="close js-feature-point-close"></span>
                  Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят для городских и пригородных условий.
                </span>
              </span>

              <span class="feature-point js-feature-point" style="top: 8%; left: 43%">
                <span>
                  <span class="close js-feature-point-close"></span>
                  Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с регулируемым подъемом, благодаря чему велосипед имеет повышенную комфортабельность.
                </span>
              </span>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="normal-m group">
        <a href="#" class="not-mobile fl product-features-link js-toggle-product-features"><span>Показать особенности</span><span>Скрыть особенности</span></a>

        <?php if( $images = $model->getImages('gallery') ) { ?>
          <div class="text-center">
            <div class="product-card--gallery">
              <div class="js-card-gallery-slider">
                <?php foreach($images as $image) { ?>
                  <a href="<?php echo $image?>" class="item js-gallery-item">
                    <img src="<?php echo $image->pre?>" alt="" />
                  </a>
                <?php } ?>
              </div>
              <span class="tos-prev" id="card-gallery-prev"></span>
              <span class="tos-next" id="card-gallery-next"></span>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="product-card--shop-features not-mobile">
        <div class="feature">
          <div class="feature--icon">
            <img src="/i/shop-feature-icon-1.png" alt="" />
          </div>
          <div class="feature--text">
            Бесплатная доставка, сборка и настройка<br />
            велосипедов и тренажеров по Москве
          </div>
        </div>

        <div class="feature">
          <div class="feature--icon">
            <img src="/i/shop-feature-icon-2.png" alt="" />
          </div>
          <div class="feature--text">
            Доставка по всей России<br />
            бесплатно или со скидкой
          </div>
        </div>

        <div class="feature">
          <div class="feature--icon">
            <img src="/i/shop-feature-icon-3.png" alt="" />
          </div>
          <div class="feature--text">
            Крупнейший веломагазин<br />
            в Москве! 600 кв. м. велосипедов!
          </div>
        </div>
      </div>

      <div class="product-card--action-buttons">
        <a href="" class="btn compare-btn"></a>
        <a href="" class="btn fav-btn"></a>
        <script type="text/javascript" src="//yastatic.net/es5-shims/0.0.2/es5-shims.min.js" charset="utf-8"></script>
        <script type="text/javascript" src="//yastatic.net/share2/share.js" charset="utf-8"></script>
        <div class="ya-share2" data-services="vkontakte,facebook,odnoklassniki,moimir,gplus,twitter,lj" data-limit="0"></div>
      </div>
    </div>

    <div class="product-card--main-info tabs js-tabs">
      <ul class="tabs-nav">
        <li><a href="#sizes-tab-1">Магазин</a></li>
        <li><a href="#sizes-tab-2">Склад (самовывоз)</a></li>
      </ul>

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
                <?php if ( true ) { // тут нужна проверка, идет ли подарок в комплекте ?>
                  <a href="" class="green s14 bb gift-link">+ подарок на 2 000 руб.</a>
                <?php } ?>
              </div>
            </div>
          </div>
          <?php if( $offers = $model->getOffers() ) {?>
            <div class="extended-m">
              <div class="product-card--sizes-label light m5">Выберите размер рамы:</div>
              <div class="tabs-content">
                <div class="tabs-panel" id="sizes-tab-1">
                  <div class="product-card--sizes js-size-toggler">
                    <?php foreach($offers as $offer) {?>
                      <?php $basketData = $this->basket->prepareInputData($offer);?>
                      <span class="size" data-id="<?php echo $basketData['data-id'];?>" data-type="<?php echo $basketData['data-type'];?>"><span class="bb"><?php echo $offer->name?></span></span>
                    <?php }?>
  <!--                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>
                    <span class="size"><span class="bb">22""</span> (185-200 см)</span>
                    <span class="size"><span class="bb">20""</span> (175-190 см)</span>
                    <span class="size"><span class="bb">18""</span> (165-180 см)</span>
                    <span class="size"><span class="bb">17""</span> (155-170 см)</span>
                    <span class="size"><span class="bb">16""</span> (145-160 см)</span>-->
                  </div>
                  <div class="s14 mm product-card--active-size">Выбрана рама: 17" для роста 155-170 см</div>
                </div>

                <div class="tabs-panel" id="sizes-tab-2">
                  <div class="product-card--sizes js-size-toggler">
                    <span class="size"><span class="bb">24""</span> (197-207 см)</span>
                    <span class="size"><span class="bb">22""</span> (185-200 см)</span>
                    <span class="size"><span class="bb">20""</span> (175-190 см)</span>
                    <span class="size"><span class="bb">18""</span> (165-180 см)</span>
                  </div>
                  <div class="s14 mm product-card--active-size">Выбрана рама: 17" для роста 155-170 см</div>
                </div>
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

          <div class="product-card--buttons group">
            <?php echo $this->basket->buttonAdd(array(), array('Купить', 'В корзине'), array(
              'class' => 'btn green-btn h70btn wide-btn s36 light buy-btn',
              'href' => $this->createUrl('order/firstStep'),
              'beforeSend' => '
              $(".product-card--active-size").text("Выберите размер");
               return;
               '
            ))?>

            <?php echo ViewHelper::getFastOrderButton($model, array('class' => 'btn green-contour-btn h36btn wide-btn s19 one-click-btn js-overlay'), 'Купить<br class="only-mobile" /> в 1 клик');?>
          </div>
        </div>

        <div class="product-card--main-info-bottom">
          <div class="product-card--delivery-block">
            <div class="group credit-info">
              <div class="item l-main">
                <div class="item--icon">
                  <span><img src="/i/card-icon-credit.png" alt="" /></span>
                </div>
                <div class="item--text">
                  <a href="">Кредит</a> от 10 000 руб.
                </div>
              </div>

              <div class="item r-main">
                <div class="item--icon">
                  <span><img src="/i/card-icon-instalments.png" alt="" /></span>
                </div>
                <div class="item--text">
                  <a href="">Рассрочка</a> от 10 000 руб.
                </div>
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
  </div>
</div>

<?php $this->renderPartial('one/_tabs', $_data_)?>