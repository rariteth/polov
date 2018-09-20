<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 */
?>

<div class="catalogue-page--sorting">
  <button class="mobile-filter-link not-desktop js-show-mobile-filter">Фильтры</button>
  <span class="select-container">
      <?php $this->widget('FListViewPageSize', array(
        'template' => '{input}',
      )); ?>
    </span>
  <span class="select-container">
    <?php $this->widget('FListViewSorting', array(
      'containerClass' => null,
      'dropDownContainerClass' => null,
      'listOfDropDowns' => [[
        'template' => '{input}',
        'items' => [
          'default' => 'Порядок. Не важно',
          'price_up' => Yii::t('app', 'Сначала дешевые'),
          'price_down' => Yii::t('app', 'Сначала дорогие'),
        ],
      ]]
    )); ?>
    </span>
</div>


<?php /*
<div class="catalogue-sorting--item">
  <div class="sort-label">
    Отображение
  </div>
  <?php $this->widget('FListViewSkin', array(
    'itemClass' => 'catalogue-view-icon',
    'tableClass' => 'tile-view',
    'listClass' => 'line-view',
    'reverse' => true
  ))?>
</div>
 */?>
