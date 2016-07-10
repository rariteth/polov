<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div>
  <?php foreach($model->getOffers() as $offer) {?>
    <div><?php echo ViewHelper::getBasketButtonForOffer($offer, array(), $offer->getName());?></div>
  <?php }?>

</div>
