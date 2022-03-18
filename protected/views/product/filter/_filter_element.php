<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElement $element
 * @var integer $counter
 */
?>
<?php echo $element->ui()->begin('filter__group filter__group--collapsible js-spoiler js-save-spoiler-state');?>
    <legend class="filter__group-caption <?php echo $element->ui()->collapseTogglerClass()?>">
      <?php echo $element->label?>
      <?php if( !empty($element->notice) ) {?>
        <!--noindex-->
        <i class="text-hint hint-anchor" data-tooltip-on-click="">
          <div class="text-hint__content hint-content">
            <div class="text-container">
              <?php echo $element->notice?>
            </div>
          </div>
        </i>
        <!--/noindex-->
      <?php }?>
      <i class="filter__group-toggler"></i>
    </legend>
      <div class="filter__group-body js-spoiler-body">
        <ul>
        <?php foreach($element->getItems() as $item) { ?>
          <li>
            <?php
            if( $item->isSelected() )
              echo $item->renderSelectedItem('{beginLabel}{labelTitle} {input}{endLabel}', ['class' => 'checkbox js-checkbox is-checked', 'data-id' => "{$element->id}-el-{$item->id}"]);
            else
              echo $item->render('{beginLabel}{labelTitle} {input}{endLabel}', ['class' => 'checkbox js-checkbox', 'data-id' => "{$element->id}-el-{$item->id}"]);
            ?>
            <?php if( $hint = $item->getHint() ) {?>
              <!--noindex-->
              <i class="text-hint hint-anchor" data-tooltip-on-click="">
                <div class="text-hint__content hint-content">
                  <div class="text-container">
                    <?php echo $hint?>
                  </div>
                </div>
              </i>
              <!--/noindex-->
            <?php }?>
            <span class="filter__counter">(<?php echo $item->amount; ?>)</span>
          </li>
        <?php } ?>
        </ul>
      <?php if( count($element->getItems()) > 10) {?>
        <button class="filter__group-list-toggler js-toggle-filter-list"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
      <?php }?>
    </div>
<?php echo $element->ui()->end();?>
