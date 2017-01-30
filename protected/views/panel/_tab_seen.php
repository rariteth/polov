<?php
/**
 * @var FController $this
 */
?>
<div class="products-panel-content" id="js-panel-body-seen">
  <div class="goods-carousel fav-carousel" id="js-panel-carousel-seen">
    <?php
      $this->widget('FListView', array(
        'id' => 'list-view-favorite-panel',
        'htmlOptions' => array('class' => 'carousel-container js-carousel-container'),
        'dataProvider' => new FArrayDataProvider($this->getVisited()->getReverseItems(), array('pagination' => false)),
        'itemsTagName' => 'ul',
        'itemsCssClass' => 'vitrine carousel js-products-carousel',
        'itemView' =>  '/panel/_item',
        'emptyText' => '',
      ));
    ?>
  </div>

  <div class="products-panel--footer" id="js-panel-footer-left">
    <div class="fl"></div>
  </div>
</div>