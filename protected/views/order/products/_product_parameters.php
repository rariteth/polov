<?php
/**
 * @var BasketController $this
 * @var Product $data
 * @var integer $index
 * @var ProductParameterName $item
 */
?>

<div class="product__params">
  <?php if( $data->getArticul() ) {?>
    <div class="item">
      <span class="item__label">Артикул:</span>
      <span class="item__value"><?php echo $data->getArticul() ?></span>
    </div>
  <?php }?>

  <div class="item">
    <span class="item__label">Цвет:</span>
    <span class="item__value">коричневый</span>
  </div>
  <div class="item">
    <span class="item__label">Размер:</span>
    <span class="item__value">1200x400x12</span>
  </div>

  <?php if( $items = $data->getCollectionItems() ) {?>
    <?php foreach($items as $item) {?>
      <div class="item">
        <span class="item__label"><?php echo $item->parameterName->name?>:</span>
        <span class="item__value"><?php echo $item->variant->name?></span>
      </div>
    <?php }?>
  <?php }?>
</div>
