<?php
/**
 * @var FController $this
 */
?>
<div class="products-panel-content" id="js-panel-body-left">
  <div class="goods-carousel fav-carousel" id="js-panel-carousel-left">
    <?php
      $this->widget('FListView', array(
        'id' => 'list-view-favorite-panel',
        'htmlOptions' => array('class' => 'carousel-container js-carousel-container'),
        'dataProvider' => new FArrayDataProvider($this->favorite->collection->getIterator(), array('pagination' => false)),
        'itemsTagName' => 'ul',
        'itemsCssClass' => 'vitrine carousel js-products-carousel',
        'itemView' =>  '/panel/_item',
        'skin' => array('collection' => $this->favorite),
        'emptyText' => '',
      ));
    ?>
  </div>

  <div class="products-panel--footer" id="js-panel-footer-left">
    <div class="fl">
      <?php echo $this->favorite->ui->ajaxUpdate('header-basket-block')->buttonMergeWithBasket('Переместить в корзину', array('class' => 'btn green-btn h33btn p15btn s15 uppercase'))?>
      <?php echo $this->favorite->ui->ajaxUpdate('js-wrapper-compare-header')->buttonMergeWithCompare('Добавить в сравнение', array('class' => 'btn green-btn h33btn p15btn s15 uppercase'))?>
    </div>
  </div>
</div>