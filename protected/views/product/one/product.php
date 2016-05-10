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

  <div class="s15 m3">арт. 32323</div>

  <div class="group half-m">
    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1 uppercase inline'))?>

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

<div class="wrapper level-1-paddings">
  <div class="product-card group extended-m">
    <div class="product-card--image-block">
      <?php if( $image = $model->getImage() ) { ?>
        <a href="<?php echo $image?>" class="product-card--main-image js-zoom">
          <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="animate-image" />
        </a>
      <?php } ?>

      <div class="normal-m not-mobile">
        <a href="" class="product-features-link js-toggle-product-features">Показать особенности</a>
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

          <div class="normal-m">
            <div class="product-card--sizes-label light m5">Выберите размер рамы:</div>
            <div class="tabs-content">
              <div class="tabs-panel" id="sizes-tab-1">
                <div class="product-card--sizes js-size-toggler">
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>
                </div>
                <div class="s14 mm product-card--active-size">Выбрана рама: 17" для роста 155-170 см</div>
              </div>

              <div class="tabs-panel" id="sizes-tab-2">
                <div class="product-card--sizes js-size-toggler">
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>,
                  <span class="size"><span class="bb">24""</span> (197-207 см)</span>
                </div>
                <div class="s14 mm product-card--active-size">Выбрана рама: 17" для роста 155-170 см</div>
              </div>
            </div>
          </div>

          <div class="product-card--buttons group">
            <a href="" class="btn green-btn h70btn wide-btn s36 bb uppercase buy-btn">Купить</a>
            <a href="" class="btn green-contour-btn h36btn wide-btn s19 one-click-btn"><span>Купить<br class="only-mobile" /> в 1 клик</span></a>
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