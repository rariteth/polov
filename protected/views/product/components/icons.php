<?php
/**
 * @var FController $this
 * @var Product $data
 * @var int $index
 */
?>

<?php if ($index == 0) {?>
  <div class="item item--gift"></div>
  <div class="item item--samples"></div>
  <div class="item item--spc"></div>
<?php } else if ($index == 1) {?>
  <div class="item item--floor"></div>
  <div class="item item--plinth"></div>
<?php } else if ($index == 2) {?>
  <div class="item item--discount">-5%</div>
  <div class="item item--spc"></div>
<?php } ?>

<?php /*
<div class="product__icons">
  <?php if( $data->spec ) {?>
    <i class="icon icon--leader"></i>
  <?php }?>
  <?php if( $data->novelty ) {?>
    <i class="icon icon--new"></i>
  <?php }?>
</div>
 */?>
