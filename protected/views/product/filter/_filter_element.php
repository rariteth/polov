<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElement $element
 * @var integer $counter
 * @var integer $maxOpenedPosition
 * @var \argilla\filter\components\elements\items\url\FilterElementItemUrl $item
 */
?>

<?php echo $element->ui()->begin('filter--group filter--group_collapsible', $counter > $maxOpenedPosition ? 1 : 0);?>

  <div class="filter--group-caption <?php echo $element->ui()->collapseTogglerClass()?>">
    <?php echo $element->label?>
    <div class="filter--group-toggler"></div>
  </div>

  <div class="filter--group-body js-filter-group-body">
    <?php if(($items = $element->getItems()) && count($items) >= 15) { ?>
    <div class="filter--search">
      <input type="text" class="inp js-filter-search" placeholder="Введите название" />
    </div>
    <?php } ?>

    <div class="filter--links-group">
      <?php foreach($items as $item) { ?>
        <div class="item">
          <?php
          if( $item->isSelected() )
            $item->renderRemoveButton('{beginLabel}{labelTitle} {input}{endLabel}', [], ['class' => 'radio js-checkbox is-checked'], '');
/*          else if( $item->getParent()->isSelected() )
            $item->renderAnd('{beginLabel}{labelTitle} {input}{endLabel}', [], ['class' => 'radio js-checkbox'], '');*/
          else
            $item->render('{beginLabel}{labelTitle} {input}{endLabel}', [], ['class' => 'radio js-checkbox'], '');
          ?>
          <div class="item--amount">(<?php echo $item->amount; ?>)</div>
        </div>
      <?php } ?>

      <?php if( count($items) > 10) {?>
        <button class="filter--toggle-list-btn js-toggle-filter-list"><span class="collapsed-text">Смотреть все</span><span class="expanded-text">Свернуть</span></button>
      <?php }?>
    </div>
  </div>

<?php echo $element->ui()->end();?>