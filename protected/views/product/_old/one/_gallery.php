<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>

<?php if( $images = $model->getImages('gallery') ) { ?>
  <div id="product-carousel" class="product-gallery">
    <div class="js-product-carousel">
      <?php foreach($images as $image) { ?>
        <div class="item">
          <a href="<?php echo $image?>" class="js-gallery-item">
            <img src="<?php echo $image->pre?>" alt="" />
          </a>
        </div>
      <?php } ?>
    </div>

    <div class="gallery-prev js-gallery-prev" style="display: none"></div>
    <div class="gallery-next js-gallery-next" style="display: none"></div>
  </div>
<?php } ?>
