<?php
/**
 * @var ProductController $this
 * @var FilterElementUrl $element
 */
?>
<div class="filters--group">
  <div class="filters-group--caption">
    <?php echo $element->label?>
    <a href="#" class="filters-group--hint js-ajax-overlay"></a>
    <span class="filters-group--toggler js-toggle-filters-group"></span>
  </div>
  <div class="filters-group--body<?php if ($element->getShowPopular()) echo ' has-popular-items'?>">
    <?php $has_popular_items = false; ?>
    <?php foreach($element->getItems() as $item) { ?>
      <?php if ( $item->isPopular() ) $has_popular_items = true; ?>
      <div class="checkbox-item<?php if ($item->isSelected()) echo ' is-checked' ?><?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
         <?php
          $is_checked = $item->isSelected();
          $class = $is_checked ? 'checkbox js-checkbox is-checked' : 'checkbox js-checkbox';
          $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => $class], '')?>
      </div>
    <?php } ?>
    <?php if ( $has_popular_items ) {?>
      <div class="checkbox-item long-list-toggler js-toggle-long-list"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
    <?php } ?>
  </div>
</div>