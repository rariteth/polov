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
      <span class="simple-icon new">new</span>
    <?php } ?>
    <?php if( $data->spec ) { ?>
      <span class="simple-icon leader">хит</span>
    <?php } ?>
    <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
      <span class="simple-icon sale">sale</span>
    <?php } ?>
  </div>

  <a href="<?php echo $data->getUrl()?>" class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
    <?php } ?>
  </a>

  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
  </div>

  <div class="product--article">
    <?php if( $article = $data->articul ) { ?>
      <?php echo "арт. ".$article; ?>
    <?php } ?>
  </div>

  <div class="product--price-block">
    <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
      <div class="old-price">
        <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
      </div>
    <?php } ?>
    <div class="price">
      <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
    </div>
  </div>

  <div class="product--gift-link">
    <?php if ( true ) { // тут нужна проверка, идет ли подарок в комплекте ?>
      <a href="">+ подарок на 2 000 руб.</a>
    <?php } ?>
  </div>

  <div class="text-center">
    <?php if($data->dump == ProductDump::NOT_AVAILABLE) { ?>
      <?php echo ViewHelper::getFastOrderButton($data, ['class' => 'btn green-btn h33btn w142btn s19 uppercase buy-btn one-click-btn'], 'Заказать'); ?>
    <?php } else { ?>
      <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn w142btn s19 uppercase buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
    <?php } ?>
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