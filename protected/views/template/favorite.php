<div class="favorite-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <div class="favorite-page__header">
      <h1 class="favorite-page__caption subcaption">
        <?php echo Yii::app()->meta->setHeader('Избранное')?>
      </h1>
      <button class="favorite-page__clear-button">
        <i class="icon"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'); ?></i>
        Очистить раздел
      </button>
    </div>
  </div>

  <div class="wrapper">

    <div class="vitrine">
      <?php for ($i = 0; $i < 8; $i++) {?>
        <div class="product">
          <button class="product__remove-button">
            <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'); ?>
          </button>
          <a class="product__image" href="">
            <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
          </a>
          <div class="product__icons action-icons">
            <?php if ($i == 0) {?>
              <div class="item item--gift"></div>
              <div class="item item--samples"></div>
              <div class="item item--spc"></div>
            <?php } else if ($i == 1) {?>
              <div class="item item--floor"></div>
              <div class="item item--plinth"></div>
            <?php } else if ($i == 2) {?>
              <div class="item item--discount">-5%</div>
              <div class="item item--spc"></div>
            <?php } ?>
          </div>
          <div class="product__name">
            <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
          </div>
          <div class="product__description">
            122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
          </div>
          <div class="product__footer">
            <div class="product__price">
              <div class="old-price">2 999 руб.</div>
              <div class="price">1 999 руб.</div>
            </div>
            <div class="product__unit">
              /м&sup2;
            </div>
            <a class="product__buy-button" href="">Купить</a>
          </div>
          <div class="product__actions">
            <a class="item item--favorite" href=""></a>
            <a class="item item--compare" href=""></a>
            <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
          </div>
        </div>
      <?php } ?>
    </div>

  </div>

</div>

<section class="subscribe-section">
  <div class="wrapper">
    <div class="subscribe-section__caption hero-caption">Будь первым</div>
    <div class="subscribe-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="subscribe-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('favorite-critical.css')?>
<?php Yii::app()->css->head('vitrine-critical.css')?>
