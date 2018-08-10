<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElement $element
 * @var integer $counter
 * @var \argilla\filter\components\elements\items\url\FilterElementItemUrl $item
 */
?>

<?php echo $element->ui()->begin('filter--group filter--group_collapsible', $counter > 1 ? 1 : 0);?>

  <div class="filter--group-caption <?php echo $element->ui()->collapseTogglerClass()?>">
    <?php echo $element->label?>
    <div class="filter--group-toggler"></div>
  </div>

  <div class="filter--group-body js-filter-group-body">
    <div class="filter--links-group">

      <?php foreach($element->getItems() as $item) { ?>
        <div class="item">
          <?php
          if( $item->isSelected() )
            $item->renderRemoveButton('{beginLabel}{labelTitle} {input}{endLabel}', [], ['class' => 'radio js-radio is-checked'], '');
          else
            $item->render('{beginLabel}{labelTitle} {input}{endLabel}', [], ['class' => 'radio js-radio'], '');
          ?>
          <div class="item--amount">(<?php echo $item->amount; ?>)</div>
        </div>
      <?php } ?>

      <?php if( count($element->getItems()) > 10) {?>
        <button class="filter--toggle-list-btn js-toggle-filter-list"><span class="collapsed-text">Смотреть все</span><span class="expanded-text">Свернуть</span></button>
      <?php }?>
    </div>
  </div>

<?php echo $element->ui()->end();?>

<?php /*

<div class="filters--group is-collapsed" data-index="<?php echo $element->id;?>" data-default-show="<?php echo $counter <= 4 ? 1 : 0;?>" data-storage-key="filter">
  <div class="filters-group--caption">

    <?php // <a href="#param-description-popup" class="filters-group--hint js-ajax-overlay"></a> ?>
    <span class="filters-group--toggler js-toggle-filters-group"></span>
  </div>
  <div class="filters-group--body<?php if ($element->isShowPopular() ) echo ' has-popular-items'?>">
    <?php if ( $element instanceof FilterElementSlider ) {
      $this->renderPartial('filter/_filter_price', array('element' => $filter->elements()->getByKey('price_slider', false), 'counter' => $counter) );
    } ?>
    <?php foreach($element->getItems() as $item) { ?>
      <?php echo $item->isNoIndex() ? '<!--noindex-->' : '' ?>
      <div class="checkbox-item<?php if ($item->isSelected()) echo ' is-checked' ?><?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
        <?php
          if( $item->isSelected() )
            $item->renderRemoveButton('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', ['class' => 'checkbox js-checkbox is-checked', 'rel' => 'nofollow']);
          else
            $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], array_merge(['class' => 'checkbox js-checkbox'], $item->isNoIndex() ? ['rel' => 'nofollow'] : []), '');
        ?>
      </div>
      <?php echo $item->isNoIndex() ? '<!--/noindex-->' : '' ?>
    <?php } ?>
    <?php if ( $element->isShowPopular() ) {?>
      <div class="checkbox-item long-list-toggler js-toggle-long-list"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
    <?php } ?>
  </div>
</div>
*/?>
