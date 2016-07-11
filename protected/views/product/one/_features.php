<?php
/**
 * @var Product $model
 */
?>

<?php if( $features = $model->getFeatures() ) { ?>
  <div class="product-card--features js-card-features" style="display: none">
    <?php foreach($features as $feature) { ?>
      <a href="#features-popup" class="feature js-overlay"><img src="<?php echo $feature->image?>" alt="<?php echo $feature->name?>"></a>
    <?php } ?>
  </div>

  <div class="popup product-features-popup" id="features-popup">
    <span class="popup--close js-popup-close"></span>

    <div class="popup--caption">
      <span>Важнейшие преимущества модели</span>
    </div>

    <div class="popup-features-container">
      <?php foreach($features as $feature) { ?>
      <div class="feature">
        <div class="feature--icon"><img src="<?php echo $feature->blackImage?>" alt="" /></div>
        <div class="feature--text"><?php echo $feature->notice?></div>
      </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>