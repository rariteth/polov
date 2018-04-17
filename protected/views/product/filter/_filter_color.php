<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElementParameterColor $element
 */
?>
<?php echo $element->ui()->begin('filter--group', $counter > 1 ? 1 : 0);?>

    <div class="filter--group-header <?php echo $element->ui()->collapseTogglerClass()?>">
      <div class="filter--group-name"><?php echo $element->label;?></div>
      <i class="filter--group-arrow"></i>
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

<?php echo $element->ui()->end();?>
