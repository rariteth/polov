<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 */
?>

<div class="sort-item">
  <?php $this->widget('FListViewSorting', array(
    'containerClass' => null,
    'dropDownContainerClass' => 'select-container gray-select sorting-select',
  )); ?>
</div>

<div class="sort-item">
  <?php $this->widget('FListViewPageSize', array(
    'containerClass' => null,
    'dropDownContainerClass' => 'select-container gray-select amount-select',
  )); ?>
</div>

<div class="sort-item">
  <span class="list-view-toggler tablet-view active"></span>
  <span class="list-view-toggler line-view"></span>
</div>