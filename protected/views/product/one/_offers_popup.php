<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div <?php /*class="product-card--sizes"*/ ?>>
  <?php foreach($model->getOffers() as $offer) {?>
    <?php if( empty($offer->getShortName()) ) continue;?>
    <div><?php echo ViewHelper::getBasketButtonForOffer($offer, array('class' => 'size'), $offer->getShortName('рост '));?></div>
  <?php }?>
</div>