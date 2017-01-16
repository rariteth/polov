<?php
/**
 * @var FController $this
 */
?>
<div class="products-panel-content" id="js-panel-body-right">
  <div class="goods-carousel basket-carousel" id="js-panel-carousel-right">
    <?php
      $this->widget('FListView', array(
        'id' => 'list-view-basket-panel',
        'htmlOptions' => array('class' => 'carousel-container js-carousel-container'),
        'dataProvider' => new FArrayDataProvider($this->basket->collection->getIterator(), array('pagination' => false)),
        'itemsTagName' => 'ul',
        'itemsCssClass' => 'vitrine carousel js-products-carousel',
        'itemView' =>  '/panel/_item',
        'skin' => array('collection' => $this->basket),
        'emptyText' => 'Корзина пуста',
      ));
    ?>
  </div>

  <div class="products-panel--footer" id="js-panel-footer-right">
    <div class="fl">
      <a href="<?php echo $this->createUrl('order/firstStep')?>" class="btn green-btn h33btn p15btn s15 uppercase">Оформить заказ</a>
    </div>

    <?php /*
    <form class="fr form one-line-form" action="/" method="post">
      <div class="form-row">
        <label class="form-label" for="phone100">Телефон</label>
        <div class="form-field">
          <input type="text" name="" id="phone100" class="inp tel-inp panel-fast-order-phone" value="<?php echo Yii::app()->user->profile->phone?>" />
        </div>
        <div class="form-submit">
          <input type="submit" class="btn black-btn h31btn p15btn s15 uppercase form-submit" value="купить в 1 клик" />
        </div>
      </div>
    </form>
 */?>
  </div>
</div>