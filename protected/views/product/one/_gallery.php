<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var Product $color
 */
?>

<?php $gallery = array_merge($model->getImages(), $model->getImages('gallery')); ?>
<?php if( $model->getImages('gallery') ) { ?>
  <div class="product-card--gallery">
    <div class="js-product-gallery">
      <?php foreach($gallery as $image) { ?>
        <div class="item">
          <img src="<?php echo $image->pre?>" alt="Фото товара <?php echo $model->getHeader()?>" title="Фото товара <?php echo $model->getHeader()?>" />
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<?php if( $model->getImage() ) { ?>
  <div class="product-card--main-image">
    <ul class="js-product-main-image js-gallery">
      <?php foreach($gallery as $image) { ?>
      <li>
        <a href="<?php echo $image?>" class="js-gallery-item">
          <img src="<?php echo $image?>" alt="Фото товара <?php echo $model->getHeader()?>" title="Фото товара <?php echo $model->getHeader()?>" />
        </a>
      </li>
      <?php } ?>
    </ul>
  </div>
<?php } ?>