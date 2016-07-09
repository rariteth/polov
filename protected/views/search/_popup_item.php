<?php
/**
 * @var string $name
 * @var string $image
 * @var string $price
 * @var string $articul
 */
?>
<div class="autocomplete-item nofloat">
  <?php if( $image ) {?>
    <div class="autocomplete-pic">
      <img src="<?php echo $image;?>"/>
    </div>
  <?php }?>
  <div class="autocomplete-content">
    <span><?php echo $name;?></span>
    <br/><?php echo $articul;?>
    <?php if( PriceHelper::isNotEmpty($price)  ) {?>
      <div class="autocomplete-price bb"><?php echo PriceHelper::price($price, ' руб.');?></div>
    <?php }?>
  </div>
</div>