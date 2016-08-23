<?php
/**
 * @var FController $this
 * @var Product $model
 */
 ?>

<div class="mobile-toggler js-mobile-toggler">
  <div class="wrapper level-1-paddings">
    <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Почему в Sportiv</div>
  </div>
  <div class="shop-features-block normal-m mobile-m0 mobile-toggler--body">
    <div class="wrapper">
      <div class="inner level-1-paddings">
        <div class="features-container">
          <div class="feature tagline"></div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-1.png" alt="" />
              <div class="feature--caption">Гарантия<br />низких цен</div>
              <div class="feature--text">Скидки и подарки<br />с первой покупки</div>
            </div>
          </div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-2.png" alt="" />
              <div class="feature--caption">Бесплатная<br />доставка<br />велосипедов</div>
              <div class="feature--text">по Москве</div>
            </div>
          </div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-3.png" alt="" />
              <div class="feature--caption">Доставка<br />по всей<br />России</div>
              <div class="feature--text">Крупнейшими перевозчиками</div>
            </div>
          </div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-4.png" alt="" />
              <div class="feature--caption">Крупнейший веломагазин<br />в Москве</div>
              <div class="feature--text">600 кв. м. велосипедов!</div>
            </div>
          </div>
        </div>

        <div class="shop-features-text">
          <?php echo $this->textBlockRegister('shop-features-text')?>
        </div>
      </div>
    </div>
  </div>
</div>