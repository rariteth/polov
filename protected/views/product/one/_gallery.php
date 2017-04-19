<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>

<?php if( $images = $model->getImages('gallery') ) { ?>
  <div id="product-carousel" class="product-carousel">
    <div class="carousel-container">
      <ul class="js-gallery">
        <?php foreach($images as $image) { ?>
          <li>
            <a href="<?php echo $image?>" class="js-gallery-item">
              <img src="<?php echo $image->pre?>" alt="" />
            </a>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
<?php } ?>