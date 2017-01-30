<?php
/**
 * @var FController $this
 */
?>
<div class="products-panel-content" id="js-panel-body-compare">
  <div class="goods-carousel compare-carousel" id="js-panel-carousel-compare">
    <?php
      $this->widget('FListView', array(
        'id' => 'list-view-compare-panel',
        'htmlOptions' => array('class' => 'carousel-container js-carousel-container'),
        'dataProvider' => new FArrayDataProvider($this->compare->collection->getIterator(), array('pagination' => false)),
        'itemsTagName' => 'ul',
        'itemsCssClass' => 'vitrine carousel js-products-carousel',
        'itemView' =>  '/panel/_item',
        'skin' => array('collection' => $this->compare),
        'emptyText' => '',
      ));
    ?>
  </div>
  <div class="products-panel--footer" id="js-panel-footer-compare">
    <div class="fl">
      <a href="<?php echo $this->createUrl('compare/index')?>" class="btn green-btn h33btn p15btn s15 uppercase">Сравнить</a>
    </div>


  </div>
</div>