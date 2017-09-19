<?php
/**
 * @var FController $this
 */
?>
<?php $dataProvider = ProductListFactory::getInstance()->createWineOfDataDataProvider(5)->getRandomDataProvider() ?>
<?php if( $dataProvider->totalItemCount > 0 ) { ?>
  <div class="wine-of-the-day not-small-handheld">
    <div class="h2 bb text-center m35"><?php echo Utils::ucfirst(Arr::reset($dataProvider->getData())->section->name)?> дня</div>
    <?php $this->widget('FListView', array(
      'id' => 'wine_day_product_list',
      'itemsCssClass' => 'vitrine tile-view menu-slider js-menu-slider',
      'dataProvider' => $dataProvider,
      'itemView' => '/product/_product_block'
    ));
    ?>
  </div>
<?php } ?>