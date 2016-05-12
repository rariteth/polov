<?php
/**
 * @var ProductType[] $types
 * @var FActiveDataProvider $dataProvider
 */
?>

<?php foreach($types as $type) {?>
  <?php echo $type->name;?>

  <section class="main-section">
    <?php $this->widget('FListView', array(
      'id' => 'product_list',
      'itemsCssClass' => 'vitrine catalogue',
      'pagerCssClass' => 'pager fr',
      'columnsCount' => 4,
      'productDummy' => '<div class="product product-dummy"></div>',
      'dataProvider' => $dataProvider,
      'itemView' => '_product_block',
      ));
    ?>
  </section>

<?php }?>