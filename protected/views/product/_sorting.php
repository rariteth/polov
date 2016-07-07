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

<div class="sort-item view-togglers">
  <?php $this->widget('FListViewSkin', array(
    'itemClass' => 'list-view-toggler',
    'tableClass' => 'tablet-view',
    'listClass' => 'line-view',
    'reverse' => true
  ))?>
  <?php /*
  <span class="list-view-toggler tablet-view active"></span>
  <span class="list-view-toggler line-view"></span>
  */ ?>
</div>

<a href="#left-filter" class="sort-item mobile-filters-link btn black-btn wide-btn s18 light js-mobile-filters-link">Фильтры</a>