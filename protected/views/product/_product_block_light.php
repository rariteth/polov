<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<a href="<?php echo $data->getUrl()?>" class="product">
  <div class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader())?>" />
    <?php }?>

  </div>
  <div class="product--name">
    <?php echo $data->getHeader()?>
  </div>

  <div class="product--price">
    <div class="product-price--label">
      Цена
    </div>
    <div class="group">
      <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
        <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), null)?></div>
      <?php } ?>
      <div class="price"><?php echo PriceHelper::price($data->getPrice(), null)?></div>
    </div>
    <div class="product-price--currency">
      руб.
    </div>
  </div>
</a>