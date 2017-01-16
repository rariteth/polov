<?php
/**
 * @var FavoriteController $this
 * @var FPagination $pages
 * @var FActiveDataProvider $dataProvider
 */
?>

<?php $this->favorite->ui->ajaxUpdate('js-favorite-wrapper')?>

<div id="js-favorite-wrapper">
  <div class="wrapper level-1-paddings">
    <div class="normal-m">
      <?php $this->renderPartial('/_breadcrumbs');?>
    </div>
    <?php  ViewHelper::header('Избранное')?>
  </div>

  <div class="wrapper level-1-paddings">
    <div class="normal-m">
    <?php if( $dataProvider->totalItemCount > 0 ) {?>
      <section class="product-results">
        <?php $this->widget('FListView', array(
          'itemsCssClass' => 'vitrine compare',
          'dataProvider' => $dataProvider,
          'itemView' => '/product/_product_block_compare',
          'skin' => array('collection' => $this->favorite),
        ))?>
      </section>

    <?php } else { ?>
        <div class="nofloat m20"></div>
        <p class="normal-m">Нет выбранных элементов.</p>
    <?php }?>
    </div>
  </div>
</div>