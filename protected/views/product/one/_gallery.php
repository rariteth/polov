<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var Product $color
 */
?>

<?php $gallery = array_merge($model->getImages(), $model->getImages('gallery')); ?>

<div class="product-card--main-image js-gallery">
  <?php if( $image = $model->getImage() ) { ?>
    <a href="<?php echo $image?>" class="js-gallery-item">
      <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="animate-image" />
    </a>
  <?php } ?>

  <div class="product-card--companions">
    <div class="product-card--companions-caption">Компаньоны (6 шт)</div>
    <div class="product-card--companions-slider-container">
      <div class="product-card--companions-slider js-gallery-slider">
        <a class="item js-toggle-companion" href="" data-image="/f/images/companion-1.jpg" data-article="OP21101" data-price="21560">
          <img src="/f/images/companion-1.jpg" alt="" />
        </a>
        <a class="item js-toggle-companion" href="" data-image="/f/images/companion-2.jpg" data-article="OP21102" data-price="21560">
          <img src="/f/images/companion-2.jpg" alt="" />
        </a>
        <a class="item js-toggle-companion" href="" data-image="/f/images/companion-3.jpg" data-article="OP21103" data-price="21560">
          <img src="/f/images/companion-3.jpg" alt="" />
        </a>
        <a class="item js-toggle-companion" href="" data-image="/f/images/companion-4.jpg" data-article="OP21104" data-price="21560">
          <img src="/f/images/companion-4.jpg" alt="" />
        </a>
        <a class="item js-toggle-companion" href="" data-image="/f/images/companion-5.jpg" data-article="OP21105" data-price="21560">
          <img src="/f/images/companion-5.jpg" alt="" />
        </a>
        <a class="item js-toggle-companion" href="" data-image="/f/images/companion-2.jpg" data-article="OP21106" data-price="21560">
          <img src="/f/images/companion-2.jpg" alt="" />
        </a>
      </div>
    </div>
  </div>

  <div class="companion-popup" id="companion-popup">
    <button class="companion-popup--close js-close-companion"></button>
    <div class="companion-popup--image js-companion-image"></div>
    <div class="companion-popup--buy-block">
      <div class="companion-popup--article">Арт. <span class="js-companion-article"></span></div>
      <div class="companion-popup--price"><span class="js-companion-price"></span> <span class="currency">₽</span></div>
      <a class="companion-popup--buy-button js-companion-link" href="">Купить</a>
    </div>
    <a class="companion-popup--card-link">Перейти в карточку</a>
  </div>
</div>

<?php if( $model->getImages('gallery') ) { ?>
  <div class="product-card--gallery">
    <div class="product-card--gallery-caption">
      Фото в интерьере
    </div>
    <div class="product-card--gallery-slider-container">
      <div class="product-card--gallery-slider js-gallery-slider js-gallery">
        <?php foreach($gallery as $image) { ?>
          <a class="item js-gallery-item" href="<?php echo $image?>">
            <img src="<?php echo $image->pre?>" alt="Фото товара <?php echo $model->getHeader()?>" title="Фото товара <?php echo $model->getHeader()?>" />
          </a>
        <?php } ?>
      </div>
    </div>
  </div>
<?php } ?>

<div class="product-card--gallery">
  <div class="product-card--gallery-caption">
    В другом цвете
  </div>
  <div class="product-card--gallery-slider-container">
    <div class="product-card--gallery-slider js-gallery-slider">
      <a class="item" href="">
        <img src="/f/images/companion-2.jpg" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/companion-3.jpg" alt="" />
      </a>
    </div>
  </div>
</div>
