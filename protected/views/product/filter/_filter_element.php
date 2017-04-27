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
  <div class="filters-group--body<?php if ($element->isShowPopular() ) echo ' has-popular-items'?>">
    <?php foreach($element->getItems() as $item) { ?>
      <div class="checkbox-item<?php if ($item->isSelected()) echo ' is-checked' ?><?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
        <?php
          if( $item->isSelected() )
            $item->renderRemoveButton('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', ['class' => 'checkbox js-checkbox is-checked']);
          else
           $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'checkbox js-checkbox'], '');
        ?>
      </div>
    <?php } ?>
    <?php if ( $element->isShowPopular() ) {?>
      <div class="checkbox-item long-list-toggler js-toggle-long-list"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
    <?php } ?>
  </div>
</div>