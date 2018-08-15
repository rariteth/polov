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
      <dt class="item--label">Артикул:</dt>
      <dd class="item--value"><?php echo $data->getArticul() ?></dd>
    </dl>
  <?php }?>
  <?php
  /**
   * Страна
   * Материал
   * Ширина
   * Длина
   */
  ?>
    <?php if ($data->country) {?>
      <dl class="item">
        <dt class="item--label">Страна:</dt>
        <dd class="item--value"><?php echo $data->country->name ?></dd>
      </dl>
    <?php }?>
    <?php
    $parameter = $data->getParameterByKey('vid');
    if ($parameter instanceof ProductParameterName)
    { ?>
      <dl class="item">
        <dt class="item--label">Материал:</dt>
        <dd class="item--value"><?php echo $parameter->value ?></dd>
      </dl>
    <?php }?>
    <?php if ($data->size()->getWidthMeter()) {?>
      <dl class="item">
        <dt class="item--label">Ширина:</dt>
        <dd class="item--value"><?php echo $data->size()->getWidthMeter() ?> м</dd>
      </dl>
    <?php }?>
    <?php if ($data->size()->getLengthMeter()) {?>
      <dl class="item">
        <dt class="item--label">Длина:</dt>
        <dd class="item--value"><?php echo $data->size()->getLengthMeter() ?> м</dd>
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
