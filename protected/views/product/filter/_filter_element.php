<?php
/**
 * @var ProductController $this
 * @var FilterElementUrl $element
 */
?>
<div class="box js-toggle-container">
  <h4><?php echo $element->label?>:</h4>
  <ul class="area-product-list list-unstyled">
    <?php foreach($element->getItems() as $item) { ?>
      <li class="row<?php echo $item->isSelected() ? ' selected' : '';?><?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
          <?php $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'col-md-6'], '')?>
      </li>
    <?php } ?>
  </ul>
  <?php if ( sizeof($element->getItems()) > 7 ) { ?>
    <div class="text-right text-small">
      <a href="#" class="text-default js-toggle-list"><span class="collapsed-text">Показать еще</span><span class="expanded-text">Свернуть</span></a>
    </div>
  <?php } ?>
</div>