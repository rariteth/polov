<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product js-product-list-element">
  <div class="nofloat js-parent-change-basket-parameter">
    <div class="product-icons">
      <?php if( $data->spec ) { ?>
        <span class="leader"></span>
      <?php } ?>
      <?php if( $data->novelty ) { ?>
        <span class="new">new</span>
      <?php } ?>
      <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) {?>
        <span class="discount">
          -<?php echo $economy;?>%
        </span>
      <?php }?>
    </div>
    <a href="<?php echo $data->getUrl()?>" class="product-image">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
      <?php } ?>
    </a>

    <div class="inner no-overflow">
      <div class="product-name">
        <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
      </div>

    </div>
  </div>

</div>