<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<div class="product--name">
  <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
</div>
<div class="product--article">
  <?php if( $article = $data->articul ) { ?>
    <?php echo "арт. ".$article; ?>
  <?php } ?>
</div>

<div class="group">
  <div class="product-details--left">
    <?php if( $features = array_slice($data->getFeatures(), 0, 6) ) { ?>
    <div class="product-details--features">
      <?php foreach($features as $feature) { ?>
      <span class="feature">
        <img src="<?php echo $feature->image?>" alt="<?php echo $feature->name?>" />
      </span>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="product-details--description-block">
      <?php if( $data->getColorDataProvider()->totalItemCount ) {?>
        <div class="product-card--other-colors-wrapper">
          <div class="product-card--other-colors js-other-colors-carousel">
            <div class="product-card--other-colors-carousel">
              <div class="inner">
                <?php foreach($data->getColorDataProvider()->getData() as $product) {?>
                  <?php if( $color = $product->getParameterByKey('color') ) {?>
                    <a href="<?php echo $product->getUrl();?>" style="background: <?php echo $color->variant->notice?>"></a>
                  <?php }?>
                <?php } ?>
              </div>
            </div>
            <span class="carousel-prev"></span>
            <span class="carousel-next"></span>
          </div>
        </div>
      <?php }?>

      <a href="<?php echo $data->getUrl()?>" class="vertical-group product--image">
        <?php if( $image = $data->getImage() ) { ?>
          <img class="animate-image" src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
        <?php } ?>
      </a>

      <?php if( ($parameter = $data->getParameterByKey('product_features')) && ($values = $parameter->getValues()) ) { ?>
      <div class="vertical-group product-details--description">
        <?php foreach(array_slice($values, 0, 5) as $variant) { ?>
        <p><?php echo $variant->name?></p>
        <?php } ?>
      </div>
      <?php } ?>

      <?php if( $deliveryText = $data->partition->text_delivery_list ) {?>
        <div class="vertical-group product-details--delivery">
          <?php echo $deliveryText;?>
        </div>
      <?php }?>
    </div>
  </div>

  <div class="product-details--right">

    <?php $this->renderPartial('_offers_table', array('offers' => $data->getOffers(), 'data' => $data, 'short' => true))?>

    <div class="vertical-group">
      <div class="product-details--price-block m10">
        <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
          <div class="discount-half">
            <div class="discount-percent"><?php echo $economy?>%</div>
            <div class="economy-block">
              <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
                <div class="old-price">
                  <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
                </div>
              <?php } ?>
              <div class="economy">скидка <?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), 'руб.')?></div>
            </div>
          </div>
        <?php } ?>
        <div class="price-half">
          <div class="price">
            <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
          </div>
        </div>
      </div>


    </div>

  </div>
  <?php // <div class="vertical-group"> ?>
    <a href="<?php echo $data->getUrl()?>" class="product-details--card-link s18"><span>Перейти в карточку товара</span></a>
  <?php // </div> ?>
</div>