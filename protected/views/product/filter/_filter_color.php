<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElementParameterColor $element
 * @var $counter
 * @var $maxOpenedPosition
 * * @var \argilla\filter\components\elements\items\url\FilterElementItemUrlColor $item
 */
?>
<?php echo $element->ui()->begin('filter--group filter--group_collapsible', $counter > $maxOpenedPosition ? 1 : 0);?>

  <div class="filter--group-caption <?php echo $element->ui()->collapseTogglerClass()?>">
    <?php echo $element->label;?>
    <div class="filter--group-toggler"></div>
  </div>

  <div class="filter--group-body is-expanded js-filter-group-body">
    <div class="filter--colors-group">
    <?php foreach($element->items as $item) { ?>
      <div class="item">
        <?php
        if( $item->isSelected() )
          $item->renderRemoveButton('{beginLabel}{input}{endLabel}', [], ['class' => 'color-box js-checkbox is-checked', 'style' => 'background-color: '.$item->getColor()], '');
        else
          $item->render('{beginLabel}{input}{endLabel}', [], ['class' => 'color-box js-checkbox', 'style' => 'background-color: '.$item->getColor()], '');
        ?>
      </div>
    <?php } ?>
    </div>
  </div>

<?php echo $element->ui()->end();?>
