<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\elements\FilterElement $element
 * @var integer $counter
 */
?>
<?php echo $element->ui()->begin('filter--group', $counter > 2 ? 1 : 0);?>

  <div class="filter--group-header <?php echo $element->ui()->collapseTogglerClass()?>">
    <div class="filter--group-name"><?php echo $element->label?></div>
    <i class="filter--group-arrow"></i>
  </div>
  <div class="filter--group-body">
    <?php foreach($element->getItems() as $item) { ?>
      <div class="filter--checkbox">
        <?php
        if( $item->isSelected() )
          $item->render('{beginLabel}{labelTitle} / {amount} шт {input}{endLabel}', [], ['class' => 'js-checkbox checked'], '');
        else
          $item->render('{beginLabel}{labelTitle} / {amount} шт {input}{endLabel}', [], ['class' => 'js-checkbox'], '');
        ?>
      </div>
    <?php } ?>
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
      $this->renderPartial('filter/_filter_price', array('element' => $filter->getElementByKey('price_slider', false), 'counter' => $counter) );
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