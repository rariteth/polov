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
        'default' => 'Не важно',
        'popular_up' => Yii::t('app', 'Сначала популярные'),
        'price_up' => Yii::t('app', 'По возрастанию цены'),
        'price_down' => Yii::t('app', 'По убыванию цены'),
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