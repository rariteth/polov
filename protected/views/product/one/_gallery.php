<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>

<?php $gallery = array_merge($model->getImages(), $model->getImages('gallery')); ?>
<?php if( $model->getImages('gallery') ) { ?>
  <div class="product-card--gallery">
    <div class="js-product-gallery">
      <?php foreach($gallery as $image) { ?>
        <div class="item">
          <img src="<?php echo $image->pre?>" alt="" />
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<?php if( $image = $model->getImage() ) { ?>
  <div class="product-card--main-image">
    <ul class="js-product-main-image js-gallery">
      <li>
        <a href="<?php echo $image?>" class="js-gallery-item">
          <img src="<?php echo $image->big?>" alt="" />
        </a>
      </li>
    </ul>
  </div>
<?php } ?>
