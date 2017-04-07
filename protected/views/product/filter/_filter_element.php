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
  <div class="filters-group--body">
    <?php foreach($element->getItems() as $item) { ?>
      <div class="checkbox-item" <?php echo $item->isSelected() ? ' selected' : '';?><?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
         <?php $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'checkbox js-checkbox'], '')?>
      </div>
    <?php } ?>
  </div>
</div>

<?php /*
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
 */