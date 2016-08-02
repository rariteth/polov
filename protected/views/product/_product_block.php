<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product">
  <div class="product--icons">
    <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
      <div class="discount">
        <div class="discount-percent"><?php echo $economy?>%</div>
        <div class="economy">экономия<br /><?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), ' руб.')?></div>
      </div>
    <?php } ?>
    <?php if( $data->novelty ) { ?>
      <span class="simple-icon new"><span>Новинка</span></span>
    <?php } ?>
    <?php if( $data->spec ) { ?>
      <span class="simple-icon leader"><span>Хит продаж</span></span>
    <?php } ?>
    <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
      <span class="simple-icon sale"><span>Тотальная распродажа</span></span>
    <?php } ?>
    <?php if ( false ) { ?>
      <span class="simple-icon action"><span>Акция</span></span>
    <?php } ?>
    <?php if ( false ) { ?>
      <span class="simple-icon specialprice"><span>Специальная цена</span></span>
    <?php } ?>
  </div>

  <a href="<?php echo $data->getUrl()?>" class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <?php if( empty($widget->skin['lazyLoaderDisabled']) ) {?>
        <img class="animate-image js-lazy-load-img" src="/i/default.png" data-src="<?php echo $image->pre?>" data-src-retina="<?php echo $image->big?>" alt="<?php echo $data->getHeader()?>" />
      <?php } else {?>
        <img class="animate-image" src="<?php echo $image->pre?>" data-src-retina="<?php echo $image->big?>" alt="<?php echo $data->getHeader()?>" />
      <?php }?>
      <noscript><img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" /></noscript>
    <?php } ?>
    <?php // <span class="fictive-icon">Фиктивный товар</span> ?>
  </a>

  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
  </div>

  <div class="product--article">
    <?php if( $article = $data->articul ) { ?>
      <?php echo "арт. ".$article; ?>
    <?php } ?>
  </div>

  <div class="product--price-block half-m">
    <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
      <div class="old-price">
        <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
      </div>
    <?php } ?>
    <div class="price">
      <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
    </div>
  </div>

  <?php /* ?>
    <div class="product--gift-link">
      <a href="#gift-popup-<?php echo $data->id?>" class="js-gift-link">+ подарок на 2 000 руб.</a>
    </div>

    <div class="gift-popup" id="gift-popup-<?php echo $data->id?>">
      <span class="popup--close js-gift-popup-close"></span>

      <div class="gift">
        <div class="gift--image-block">
          <div class="gift--article">арт. 32323</div>
          <a href=""><img src="/f/product/pre_11171_0.jpg" alt="" /></a>
        </div>
        <div class="gift--info">
          <div class="gift--caption">
            <a href="">Двухподвесный велосипед Stels Challenger V (2016)</a>
          </div>
          <div class="gift--price"><span>320 500</span> руб.</div>
          <div class="s20 bb">Бесплатно</div>
        </div>
      </div>

      <div class="gift">
        <div class="gift--image-block">
          <div class="gift--article">арт. 32323</div>
          <a href=""><img src="/f/product/pre_11171_0.jpg" alt="" /></a>
        </div>
        <div class="gift--info">
          <div class="gift--caption">
            <a href="">Двухподвесный велосипед Stels Challenger V (2016)</a>
          </div>
          <div class="gift--price"><span>320 500</span> руб.</div>
          <div class="s20 bb">Бесплатно</div>
        </div>
      </div>
    </div>
  <?php */ ?>

  <div class="text-center">
      <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn w142btn s20 buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
  </div>

  <?php if( $data->isCreditAvailable() ) { ?>
    <div class="product--credit-link">
      <a href="<?php echo $data->getUrl()?>">Кредит от <?php echo PriceHelper::price($data->getCreditPrice(), ' руб.', '')?></a>
    </div>
  <?php } ?>

  <?php echo $this->compare->buttonAdd($data, null, array('class' => 'product--compare-link'))?>
  <?php echo $this->favorite->buttonAdd($data, null, array('class' => 'product--fav-link'), FBasket::BT_TOGGLE)?>

  <a href="<?php echo $data->getUrl();?>" class="product--details-link js-show-product-details">+</a>
  <div class="product-details js-product-details">
    <span class="product-details--close js-hide-product-details"></span>
    <div class="product-details--inner js-product-details-data"></div>
  </div>
</div>