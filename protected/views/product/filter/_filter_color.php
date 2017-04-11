<?php
/**
 * @var ProductController $this
 * @var FilterElementCheckbox $element
 */
?>
  <div class="filters--group">
    <div class="filters-group--caption">
      Цвет
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="colors-group">
        <label class="wine-color color-1 js-checkbox js-wine-checkbox">
          <input type="checkbox" />
          <span class="color-name">Красный</span>
        </label>
        <label class="wine-color color-2 js-checkbox js-wine-checkbox">
          <input type="checkbox" />
          <span class="color-name">Розовый</span>
        </label>
        <label class="wine-color color-3 js-checkbox js-wine-checkbox">
          <input type="checkbox" />
          <span class="color-name">Белый</span>
        </label>
      </div>
    </div>
  </div>
<?php /*
<div class="m60">
  <div class="s19 uppercase m10">Цвет</div>
  <div class="color-filter">
    <?php foreach($element->items as $item) { ?>
    <label class="color-box" style="background: <?php echo $item->notice?>">
      <?php echo CHtml::checkBox($item->name, $item->isSelected(), array('id' => $item->cssId, 'value' => $item->id, 'class' => 'hidden'));?>
    </label>
    <?php } ?>
  </div>
</div>
 */?>