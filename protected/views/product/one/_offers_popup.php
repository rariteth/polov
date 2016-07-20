<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div class="product-card--sizes">
  <?php foreach($model->getOffers() as $offer) {?>
    <?php echo ViewHelper::getBasketButtonForOffer($offer, array('class' => 'size'), $offer->getShortName());?>
  <?php }?>
</div>