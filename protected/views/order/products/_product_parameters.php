<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var ProductParameterName $item
 */
?>

<div class="product--params">
  <?php if( $data->getArticul() ) {?>
    <dl class="item">
      <dt class="item--label">Код<span class="not-mobile"> товара</span>:</dt>
      <dd class="item--value"><?php echo $data->getArticul();?></dd>
    </dl>
  <?php }?>
  <?php if( $items = $data->getCollectionItems() ) {?>
    <?php foreach($items as $item) {?>
      <dl class="item">
        <dt class="item--label"><?php echo $item->parameterName->name?>:</dt>
        <dd class="item--value"><?php echo $item->variant->name?></dd>
      </dl>
    <?php }?>
  <?php }?>
  <?php /* ?>
  <dl class="item item_color">
    <dt class="item--label">Цвет</dt>
    <dd class="item--value"><div class="item--color" style="background: #939393"></div></dd>
  </dl>
 <?php */ ?>
</div>