<?php
/**
 * @var FController $this
 * @var Product $data
 * @var int $index
 */
?>
<?php if( $data->hasGift() ) {?>
  <div class="item item--gift hint-anchor">
    <div class="hint-content">
      <p class="bb black m3">Подарок при покупке</p>
      <p>
        Текст особенностей и&nbsp;стартовые привязки&nbsp;&mdash; предоставляет Заказчик.
        На&nbsp;фронтенде будут суммироваться ярлыки спецпредложений + особенностей. В&nbsp;карточке можно выводить побольше&nbsp;&mdash; 5&nbsp;штук.
      </p>
    </div>
  </div>
<?php }?>

<?php /*if( 0 ) { ?>
  <div class="item item--spc hint-anchor">
    <div class="hint-content">
      <p class="bb black m3">Подарок при покупке</p>
      <p>
        Текст особенностей и&nbsp;стартовые привязки&nbsp;&mdash; предоставляет Заказчик.
        На&nbsp;фронтенде будут суммироваться ярлыки спецпредложений + особенностей. В&nbsp;карточке можно выводить побольше&nbsp;&mdash; 5&nbsp;штук.
      </p>
    </div>
  </div>
<?php }*/?>

<?php if( $data->novelty) {?>
  <div class="item item--new"></div>
<?php }?>
<?php if( $data->recommendable ) {?>
  <div class="item item--recommended"></div>
<?php }?>
<?php if( $data->spec) {?>
  <div class="item item--leader"></div>
<?php }?>


<?php /*
  <div class="item item--samples"></div>
  <div class="item item--floor"></div>
  <div class="item item--plinth"></div>
*/?>

<?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) {?>
  <?php if( $discount = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
    <div class="item item--discount <?php echo SiteHelper::getDiscountColorClass($discount);?>">-<?php echo $discount;?>%</div>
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
