<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div <?php /*class="product-card--sizes"*/ ?>>
  <?php foreach($model->getOffers() as $offer) {?>
    <?php if( empty($offer->getShortName()) ) continue;?>
    <div class="size"><?php echo ViewHelper::getBasketButtonForOffer($offer, array(), $offer->getShortName('рост '));?></div>
  <?php }?>
</div>