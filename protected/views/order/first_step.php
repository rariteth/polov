<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderOverride('_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase"><?php echo Yii::app()->meta->setHeader('Корзина')?></h1>
</div>

<div class="light-gray-body basket-first-step">
  <div class="wrapper">
    <div class="basket-left-col">
      <?php
        $this->widget('FListView', array(
          'tagName' => null,
          'itemView' => 'products/_product_block',
          'template' => $this->renderPartial('products/_products', $_data_, true),
          'dataProvider'=> new FArrayDataProvider($this->basket, array('pagination' => false)),
        ));
      ?>
    </div>
  </div>
</div>