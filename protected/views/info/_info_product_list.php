<?php
/**
 * @var InfoController $this
 * @var FActiveDataProvider $dataProvider
 */
?>
<section class="main-section">
  <?php $this->widget('FListView', array(
    'id' => 'product_list',
    'itemsCssClass' => 'vitrine catalogue',
    'pagerCssClass' => 'pager fr',
    'columnsCount' => 4,
    'productDummy' => '<div class="product product-dummy"></div>',
    'dataProvider' => $dataProvider,
    'template' => '<div class="sort-block sort-block-top group normal-m">{sorter}{pager}</div>{items}<div class="sort-block sort-block-bottom group normal-m">{pager}</div>',
    'itemView' => '/product/_product_block',
  ));
  ?>
</section>