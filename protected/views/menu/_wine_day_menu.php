<?php
/**
 * @var FController $this
 * @var integer $sectionId
 */
?>

<?php if( $this->beginCache('menu/wine_of_day'.$sectionId, ['dependency' => CacheDependency::getInstance()->getFilterDependency()]) ) { ?>

  <?php $dataProvider = ProductListFactory::getInstance()->createWineOfDataDataProvider(2, $sectionId)->getRandomDataProvider() ?>
  <?php if( $dataProvider->totalItemCount > 0 ) { ?>
    <li class="menu--column menu-slider-column">
      <div class="menu-slider-column--caption"><?php echo Utils::ucfirst(Arr::reset($dataProvider->getData())->section->name)?><br> со срочной доставкой</div>
      <?php $this->widget('FListView', array(
        'id' => 'wine_day_menu_product_list'.$sectionId,
        'itemsCssClass' => 'vitrine tile-view menu-slider js-menu-slider',
        'dataProvider' => $dataProvider,
        'itemView' => '/product/_product_block_light'
      ));
      ?>
    </li>
  <?php } ?>

  <?php $this->endCache() ?>
<?php }?>
