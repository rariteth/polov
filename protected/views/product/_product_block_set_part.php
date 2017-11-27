<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>


<div class="product js-ecommerce-impression" data-ecommerce="<?php echo $this->eeCommerce->json('impression', [$data, $widget->listName]) ?>">
  <?php if( $data->getCode() ) {?>
    <div class="product--article"><?php echo $data->getCode()?></div>
  <?php }?>

  <div class="product--image-wrapper">
    <div class="product--image js-ecommerce-click" data-ecommerce="<?php echo $this->eeCommerce->json('click', [$data, $widget->listName]) ?>">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="/i/sp.gif" alt="<?php echo CHtml::encode($data->getHeader())?>" class="js-animate-image js-lazy-pic" data-src="<?php echo $image->pre?>" />
      <?php } ?>
    </div>
    <?php if( $image = $data->getImage() ) { ?>
      <div class="product--gallery js-gallery">
        <a href="<?php echo $image->big?>" class="product--zoom js-gallery-item"></a>
        <?php if( $images = $data->getImages('gallery') ) { ?>
          <div class="product--other-photos">
            <?php foreach($images as $image) { ?>
              <a href="<?php echo $image?>" class="js-gallery-item"></a>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <div class="product--name">
    <div class="js-ecommerce-click" data-ecommerce="<?php echo $this->eeCommerce->json('click', [$data, $widget->listName]) ?>">
      <?php echo $data->getHeader()?>
    </div>
  </div>

  <div class="product--icons">

    <?php echo WineHelper::getCountryIcon($data)?>

    <?php echo WineHelper::getSugarIcon($data)?>

    <?php echo WineHelper::getColorIcon($data)?>

  </div>
</div>
