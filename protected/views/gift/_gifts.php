<?php
/**
 * @var ProductController $this
 * @var FArrayDataProvider $dataProvider
 */
?>
<?php if( $dataProvider->itemCount > 0 ) {?>

<div class="product-card__gifts">
  <div class="product-card__gifts-caption">Ваш подарок</div>
  <?php
  /**
   * @var FListView $listView
   */
  $listView = $this->widget('FListView', array(
    'dataProvider' => $dataProvider,
    'itemsTagName' => null,
    'pagerContainerTag' => null,
    'itemView' => '/gift/_gift',
    'template' => '{items}',
    'htmlOptions' => array('class' => 'product-card__gifts-list gifts-list'),
  )); ?>
</div>

<?php }?>