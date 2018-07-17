<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElementParameterColor $element
 * @var $counter
 */
?>
<?php echo $element->ui()->begin('filter--group filter--group_collapsible', $counter > 1 ? 1 : 0);?>

  <div class="filter--group-caption <?php echo $element->ui()->collapseTogglerClass()?>">
    <?php echo $element->label;?>
    <div class="filter--group-toggler"></div>
  </div>

  <div class="filter--group-body js-filter-group-body">
    <div class="filter--colors-group">
    <?php foreach($element->items as $item) { ?>
      <div class="item">
        <label class="filter--colorbox js-checkbox <?php echo $item->isSelected() ? ' checked' : ''?>" style="background-color: <?php echo $item->notice?>">
          <?php $item->render()?>
          <?php //echo CHtml::checkBox($item->name, $item->isSelected(), array('id' => $item->cssId, 'value' => $item->id, 'class' => 'hidden'));?>
        </label>
      </div>
    <?php } ?>
    </div>
  </div>

<?php echo $element->ui()->end();?>
