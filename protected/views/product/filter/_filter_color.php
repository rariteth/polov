<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElementColor $element
 * @var $counter
 * @var $maxOpenedPosition
 * * @var \argilla\filter\components\elements\items\url\FilterElementItemUrlColor $item
 */
?>
<?php echo $element->ui()->begin('filter__group filter__group--collapsible js-spoiler js-save-spoiler-state');?>

<legend class="filter__group-caption js-toggle-spoiler <?php echo $element->ui()->collapseTogglerClass()?>">
  <?php echo $element->label;?>
  <i class="filter__group-toggler"></i>
</legend>

<div class="filter__group-body js-spoiler-body">
  <ul class="colors-list">
    <?php foreach($element->items as $item) { ?>
      <li>
        <?php
        if( $item->isSelected() )
          echo $item->renderSelectedItem('{beginLabel}{input}{endLabel}', ['class' => 'colorbox js-checkbox is-checked', 'style' => $item->getColorAttribute(), 'title' => $item->getLabel()]);
        else
          echo $item->render('{beginLabel}{input}{endLabel}', ['class' => 'colorbox js-checkbox', 'style' => $item->getColorAttribute(), 'title' => $item->getLabel()]);
        ?>
      </li>
    <?php } ?>
  </ul>
</div>

<?php echo $element->ui()->end();?>
