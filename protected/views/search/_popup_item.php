<?php
/**
 * @var string $name
 * @var string $image
 * @var string $price
 * @var string $articul
 */
?>
<div class="autocomplete-item">
  <?php if( $image ) {?>
    <div class="autocomplete-item--pic">
      <img src="<?php echo $image;?>"/>
    </div>
  <?php }?>
  <div class="autocomplete-item--name">
    <?php echo $name;?>
    <div class="autocomplete-item--article"><?php echo $articul;?></div>
  </div>
  <?php if( PriceHelper::isNotEmpty($price)  ) {?>
    <div class="autocomplete-item--price">
      <div class="autocomplete-price bb"><?php echo PriceHelper::price($price, ' руб.');?></div>
    </div>
  <?php }?>
  </div>
</div>