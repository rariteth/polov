<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 */
?>

<div class="catalogue-sorting--item">
  <?php $this->widget('FListViewSorting', array(
    'containerClass' => null,
    'dropDownContainerClass' => 'select-container sorting-select',
    'labelClass' => 'sort-label',
  )); ?>
</div>

<div class="catalogue-sorting--item">
  <?php $this->widget('FListViewPageSize', array(
    'containerClass' => null,
    'labelClass' => 'sort-label',
    'dropDownContainerClass' => 'select-container amount-select',
  )); ?>
</div>

<div class="catalogue-sorting--item">
  <label class="checkbox js-checkbox">
    <input type="checkbox" />
    Распродажа
  </label>
</div>

<div class="catalogue-sorting--item">
  <label class="checkbox js-checkbox">
    <input type="checkbox" />
    Срочная доставка
  </label>
</div>

<div class="catalogue-sorting--item">
  <div class="sort-label">
    Оторбажение
  </div>
  <?php $this->widget('FListViewSkin', array(
    'itemClass' => 'catalogue-view-icon',
    'tableClass' => 'tile-view',
    'listClass' => 'line-view',
    'reverse' => true
  ))?>
</div>