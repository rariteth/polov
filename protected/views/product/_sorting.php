<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 */
?>

<div class="sort-item not-mobile">
  <?php $this->widget('FListViewSorting', array(
    'containerClass' => null,
    'dropDownContainerClass' => 'select-container gray-select sorting-select',
  )); ?>
</div>

<div class="sort-item not-mobile">
  <?php $this->widget('FListViewPageSize', array(
    'template' => '<div class="select-container gray-select amount-select">{input}</div>',
    'defaultItem' => 'Показывать по'
  )); ?>
</div>

<div class="sort-item view-togglers">
  <?php $this->widget('FListViewSkin', array(
    'itemClass' => 'list-view-toggler',
    'tableClass' => 'tablet-view',
    'listClass' => 'line-view',
    'reverse' => true
  ))?>
</div>

<a href="#left-filter" class="sort-item mobile-filters-link btn black-btn wide-btn s18 light js-mobile-filters-link">Фильтры</a>