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
        <a class="item" href="">
          <img src="/f/images/companion-1.jpg" alt="" />
        </a>
        <a class="item" href="">
          <img src="/f/images/companion-2.jpg" alt="" />
        </a>
        <a class="item" href="">
          <img src="/f/images/companion-3.jpg" alt="" />
        </a>
        <a class="item" href="">
          <img src="/f/images/companion-4.jpg" alt="" />
        </a>
        <a class="item" href="">
          <img src="/f/images/companion-5.jpg" alt="" />
        </a>
        <a class="item" href="">
          <img src="/f/images/companion-2.jpg" alt="" />
        </a>
      </div>
    </div>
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
