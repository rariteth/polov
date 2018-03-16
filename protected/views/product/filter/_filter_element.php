<?php
/**
 * @var ProductController $this
 * @var FilterElementUrl $element
 * @var integer $counter
 */
?>
<div class="filters--group is-collapsed" data-index="<?php echo $element->id;?>" data-default-show="<?php echo $counter <= 4 ? 1 : 0;?>" data-storage-key="filter">
  <div class="filters-group--caption">
    <?php echo $element->label?>
    <?php /* if ( $element->key == 'price' ) { ?>
      <a href="#" class="filters-group-caption--control js-chose-price">Указать точно</a>
    <?php } */ ?>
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