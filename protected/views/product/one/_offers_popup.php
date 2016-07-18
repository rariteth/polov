<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div class="product-card--sizes">
  <?php foreach($model->getOffers() as $offer) {?>
    <div class="size"><?php echo ViewHelper::getBasketButtonForOffer($offer, array(), $offer->getShortName());?></div>
  <?php }?>
</div>