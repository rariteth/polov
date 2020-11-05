<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElement $element
 * @var integer $counter
 */
?>

<?php echo $element->ui()->begin('filter__group filter__group--collapsible js-spoiler is-expanded');?>
    <legend class="filter__group-caption <?php echo $element->ui()->collapseTogglerClass()?>">
      <?php echo $element->label?>
      <i class="filter__group-toggler"></i>
    </legend>
      <div class="filter__group-body js-spoiler-body">
        <ul>
        <?php foreach($element->getItems() as $item) { ?>
          <li>
            <?php
            if( $item->isSelected() )
              echo $item->renderSelectedItem('{beginLabel}{labelTitle} {input}{endLabel}', ['class' => 'checkbox js-checkbox is-checked']);
            else
              echo $item->render('{beginLabel}{labelTitle} {input}{endLabel}', ['class' => 'checkbox js-checkbox']);
            ?>
            <span class="filter__counter">(<?php echo $item->amount; ?>)</span>
          </li>
        <?php } ?>
        </ul>
      <?php if( count($element->getItems()) > 10) {?>
        <button class="filter__group-list-toggler js-toggle-filter-list"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
      <?php }?>
    </div>
<?php echo $element->ui()->end();?>
