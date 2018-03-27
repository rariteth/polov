<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElementParameterColor $element
 */
?>
  <div class="filter--group">
    <div class="filter--group-header">
      <div class="filter--group-name"><?php echo $element->label;?></div>
    </div>

    <div class="filter--group-body filter--group-body_colors">

      <?php foreach($element->items as $item) { ?>
        <div class="filter--colorbox">
          <label class="js-checkbox <?php echo $item->isSelected() ? ' checked' : ''?>" style="background: <?php echo $item->notice?>">
            <?php echo CHtml::checkBox($item->name, $item->isSelected(), array('id' => $item->cssId, 'value' => $item->id, 'class' => 'hidden'));?>
          </label>
        </div>
      <?php } ?>

    </div>
  </div>
