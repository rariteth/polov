<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 */
?>
<div class="item">
  <div class="item--label">Выводить</div>
  <?php $this->widget('FListViewPageSize', array(
    'template' => '{input}',
  )); ?>
</div>

<div class="item">
  <?php $this->widget('FListViewSorting', array(
    'containerClass' => null,
    'dropDownContainerClass' => null,
    'listOfDropDowns' => [[
      'template' => '{input}',
      'items' => [
        'default' => 'Порядок. Не важно',
        'popular_up' => Yii::t('app', 'Сначала популярные'),
        'price_up' => Yii::t('app', 'Сначала дешевые'),
        'price_down' => Yii::t('app', 'Сначала дорогие'),
      ],
    ]]
  )); ?>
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
