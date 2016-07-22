<?php
/**
 * @var string $name
 * @var string $image
 * @var string $price
 * @var string $articul
 */
?>
<div class="autocomplete-item">
  <div class="group inner">
    <?php if( $image ) {?>
      <div class="autocomplete-pic">
        <div class="s12">арт. <?php echo $articul;?></div>
        <img src="<?php echo $image;?>"/>
      </div>
    <?php }?>
    <div class="autocomplete-content">
      <div class="bb uppercase s12"><?php echo $name;?></div>
      <?php if( PriceHelper::isNotEmpty($price)  ) {?>
        <div class="text-center">
          <div class="autocomplete-price bb s19"><?php echo PriceHelper::price($price, ' <span class="s17">руб.</span>');?></div>
        </div>
      <?php }?>
    </div>
  </div>
</div>