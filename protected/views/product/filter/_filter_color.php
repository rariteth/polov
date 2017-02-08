<?php
/**
 * @var ProductController $this
 * @var FilterElementCheckbox $element
 */
?>

<div class="filter-item<?php echo !$element->isSelected() ? ' collapsed' : ''?>">
  <div class="filter-caption">
    <span>
      <span class="filter-caption-text">Цвет </span>
    </span>
    <span>
      <?php if( !empty($element->notice) ) { ?>
        <span class="question-tooltip css-tooltip tooltip-inside data-tooltip">
          <span class="tooltip" data-tooltip="<?php echo CHtml::encode($element->notice)?>"></span>
        </span>
      <?php } ?>
      <span class="toggler js-toggle-filter"></span>
    </span>
  </div>
  <div class="filter-body color-filter">
    <?php foreach($element->getItems() as $item) { ?>
      <label class="color-box" style="background: <?php echo $item->notice?>" title="<?php echo $item->label?>">
        <?php echo CHtml::checkBox($item->name, $item->isSelected(), array('id' => $item->cssId, 'value' => $item->id, 'class' => 'hidden'));?>
      </label>
    <?php } ?>

    <span class="color-box dummy"></span>
    <span class="color-box dummy"></span>
    <span class="color-box dummy"></span>
  </div>
</div>