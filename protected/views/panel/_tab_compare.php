<?php
/**
 * @var FController $this
 */
?>
<div class="products-panel-content" id="js-panel-body-compare">
  <div class="goods-carousel compare-carousel" id="js-panel-carousel-compare">
    <?php
      $this->widget('FListView', array(
        'id' => 'list-view-favorite-panel',
        'htmlOptions' => array('class' => 'carousel-container js-carousel-container'),
        'dataProvider' => new FArrayDataProvider($this->favorite, array('pagination' => false)),
        'itemsTagName' => 'ul',
        'itemsCssClass' => 'vitrine carousel js-products-carousel',
        'itemView' =>  '/panel/_item',
        'skin' => array('collection' => $this->favorite),
        'emptyText' => '',
      ));
    ?>
  </div>

  <div class="products-panel--footer"></div>
</div>