<?php
/**
 * @var FController $this
 * @var Product $data
 * @var int $index
 */
?>
<?php if( $data->hasGift() ) {?>
  <div class="item item--gift"></div>
<?php }?>

<?php if( $data->spec ) { ?>
  <div class="item item--spc"></div>
<?php }?>

<?php /*
  <div class="item item--samples"></div>
  <div class="item item--floor"></div>
  <div class="item item--plinth"></div>
*/?>

<?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) {?>
  <?php if( $discount = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
    <div class="item item--discount">-<?php echo $discount;?>%</div>
  <?php }?>
<?php }?>
<?php /*
        <?php if( $model->action ) { ?>
          <span class="icon icon_discount" title="Акция"></span>
        <?php } ?>
        <?php if( $model->spec ) { ?>
          <span class="icon icon_leader" title="Хит продаж"></span>
        <?php } ?>
        <?php if( $model->novelty ) { ?>
          <span class="icon icon_new" title="Новинка"></span>
        <?php } ?>
        <?php if( $model->free_delivery ) { ?>
          <span class="icon icon_free-delivery" title="Бесплатная доставка"></span>
        <?php } ?>
        <?php if( $model->discount ) { ?>
          <span class="icon icon_best-price" title="Лучшая цена"></span>
        <?php }
 */