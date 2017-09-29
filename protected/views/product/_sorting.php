<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 */
?>
<div class="catalogue-sorting--item">
  <div class="sort-label">Сортировка</div>
  <?php $this->widget('FListViewSorting', array(
    'dropDownContainerClass' => 'select-container sorting-select',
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

<div class="catalogue-sorting--item">
  <?php $this->widget('FListViewPageSize', array(
    'labelClass' => 'sort-label',
    'inputCssClass' => 'select-container amount-select',
  )); ?>
</div>

<?php /*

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

*/?>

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