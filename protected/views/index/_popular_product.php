<?php
/**
 * @var IndexController $this
 * @var Filter $selection
 * @var FActiveDataProvider $dataProvider
 * @var string $resultSelectedUrl
 * @var Product $product
 */
?>
<?php if($this->beginCache('index/popular', array('duration' => 300))) { ?>

  <?php $wineDataProvider = ProductListFactory::getInstance()->createWineOfDataDataProvider(1)->getRandomDataProvider()?>
  <?php if( $product = Arr::get($wineDataProvider->getDataRandom(), 0) ) {?>
    <div class="selection--popular popular-vitrine">
      <a href="<?php echo $product->getUrl();?>" class="product">
        <div class="product--heading">Популярное</div>
        <div class="product--image">
          <img src="<?php echo $product->getImage()->pre;?>" alt="" />
        </div>
        <div class="product--name">
          <?php echo $product->getHeader();?>
        </div>

        <div class="product--price">
          <div class="product-price--label">
            Цена
          </div>
          <div class="group">
            <?php if( PriceHelper::isNotEmpty($product->getPriceOld()) ) { ?>
              <div class="old-price"><?php echo PriceHelper::price($product->getPriceOld(), null)?></div>
            <?php } ?>
            <div class="price"><?php echo PriceHelper::price($product->getPrice(), null)?></div>
          </div>
          <div class="product-price--currency">
            руб.
          </div>
        </div>
      </a>
    </div>
  <?php }?>

<?php $this->endCache(); } ?>
