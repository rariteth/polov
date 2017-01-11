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
          <?php if ( $data->hasGifts() ) { ?>
            <div class="product--gift-link">
              <a href="#gift-popup-<?php echo $data->id;?>" class="green s14 bb gift-link js-gift-link">+ подарок на <?php echo PriceHelper::price($data->getGiftPrice(), ' руб.');?></a>
              <div class="gift-popup" id="gift-popup-<?php echo $data->id;?>">
                <?php $this->renderPartial('popup/_gift', array('data' => $data));?>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="product-details--buttons">
        <?php if( $data->isAvailable() ) {?>
          <?php echo ViewHelper::getFastOrderButton($data)?>
        <?php }?>
        <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn s19 uppercase buy-btn fr js-basket-button', 'href' => $this->createUrl('order/firstStep')))?>
      </div>

      <?php /* if($data->isAvailable()) { ?>
        <?php $this->renderPartial('one/price_block/_purchase_options', ['model' => $data]) ?>
      <?php } */ ?>

      <?php if( $data->isCreditAvailable() || $data->isRentAvailable() ) { ?>
      <div class="product-details--buttons">

        <?php if($data->isCreditAvailable()) { ?>
          <div class="btn credit-btn css-tooltip tooltip-bottom" data-tooltip="Указан ежемесячный платеж при покупке в кредит на 12 месяцев с нулевым первоначальным взносом. Указаны примерные условия. Оформление кредита происходит в корзине при выборе формы оплаты. Решение банка выдается в режиме онлайн. Точные условия определяет банк.">
            <?php echo $this->basket->ui->buttonOnCredit('Кредит', ['class' => 'inner'],  '.vertical-group .js-basket-button');?>
            <span class="min-price">от <?php echo PriceHelper::price($data->getCreditPrice(), ' руб.')?></span>
          </div>
        <?php } ?>

        <?php if($data->isRentAvailable()) { ?>
          <div class="btn rent-btn">
            <span class="inner js-rent-button" data-id="<?php echo $data->id ?>" data-type="Product" data-name="<?php echo $data->getName() ?>">Аренда</span>
            <span class="min-price">от <?php echo PriceHelper::price($data->getRentPrice(), ' руб.', '') ?></span>
          </div>
        <?php } ?>

        <?php /*<a href="#" class="btn instalments-btn"><span class="inner">Рассрочка</span><span class="min-price">от 10 000 руб.</span></a>*/?>
      </div>
      <?php } ?>
    </div>

  </div>
  <?php // <div class="vertical-group"> ?>
    <a href="<?php echo $data->getUrl()?>" class="product-details--card-link s18"><span>Перейти в карточку товара</span></a>
  <?php // </div> ?>
</div>