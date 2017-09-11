<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var Product $model
 */
?>
<?php if( $similarDataProvider->totalItemCount > 0 ) {?>

  <div class="analogs-section js-mobile-spoiler <?php if ($model->dump != ProductDump::NOT_AVAILABLE) { ?> is-collapsed <?php } ?>">
    <div class="wrapper text-center">
      <div class="h1 m15 bb js-mobile-spoiler-anchor">Аналоги</div>
    </div>

    <div class="vitrine-tabs js-tabs js-mobile-spoiler-body">
      <ul class="tabs-nav">
        <li><a href="#tab-1"><?php /*Регион Бордо */?></a></li>
      </ul>

      <div class="tabs-content no-overflow">
        <div class="tabs-panel" id="tab-1">
          <div class="wrapper wide">
            <?php $this->widget('FListView', array(
              'listName' => 'Аналоги / ' . $model->name,
              'id' => 'similar_product_list',
              'itemsCssClass' => 'vitrine tile-view',
              'dataProvider' => $similarDataProvider,
              'itemView' => '_product_block',
            ));
            ?>
          </div>
        </div>

      </div>
    </div>
  </div>
<?php }?>