<?php
/**
 * @var ProductController $this
 * @var Product $model
 */
?>
<div>
  <?php foreach($model->getOffers() as $offer) {?>
    <div><?php echo $offer->name?> <?php echo $this->basket->buttonAddOnPopup($offer, 'regbnm');?></div>
  <?php }?>

</div>
