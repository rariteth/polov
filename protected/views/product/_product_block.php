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
        <div class="economy">скидка<br /><?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), ' руб.')?></div>
      </div>
    <?php } ?>

    <?php ViewHelper::showProductIcons($data)?>
  </div>

  <a href="<?php echo $data->getUrl()?>" class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <?php if( empty($widget->skin['lazyLoaderDisabled']) ) {?>
        <img class="animate-image js-lazy-load-img" src="/i/default.gif" data-src="<?php echo $image->pre?>" data-src-retina="<?php echo $image->big?>" alt="<?php echo $data->getHeader()?>" />
      <?php } else {?>
        <img class="animate-image" src="<?php echo $image->pre?>" data-src-retina="<?php echo $image->big?>" alt="<?php echo $data->getHeader()?>" />
      <?php }?>
      <noscript><img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" /></noscript>
    <?php } ?>

    <?php ViewHelper::showFakeIcon($data);?>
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

   <?php if( $data->hasGifts() ) {?>
    <div class="product--gift-link">
      <?php $this->widget('AjaxPopupWidget', [
        'id' => 'giftPopup',
        'ajaxData' => ['action' => 'giftPopup'],
        'selectorClass' => 'js-popup-gift-link',
        'text' => '+ подарок',
        'ajaxUrl' => $data->getUrl(),
        'ajaxBlockOptions' => ['class' => 'gift-popup popup'],
      ]);?>
      <?php /*
      <a href="<?php echo $data->getUrl();?>" class="js-gift-ajax-link">+ подарок<?php // на 2 000 руб.?></a>
      <div class="gift-popup popup" id="gift-product-list-popup"></div>
      */?>
    </div>
   <?php }?>

  <div class="text-center">
      <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn w142btn s20 buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
  </div>

  <div class="product--credit-link">
    <?php if($data->isAvailable() && $data->isCreditAvailable() ) { ?>
      <a href="<?php echo $data->getUrl()?>">Кредит от <?php echo PriceHelper::price($data->getCreditPrice(), ' руб.', '')?></a>
    <?php } ?>

    <?php if ($data->isNotAvailable()) { ?>
      Нет в наличии
    <?php } ?>
  </div>

  <?php echo $this->compare->ui->buttonAdd($data, null, array('class' => 'product--compare-link'))?>
  <?php echo $this->favorite->ui->buttonAdd($data, null, array('class' => 'product--fav-link'), argilla\collection\ui\CollectionUI::BT_TOGGLE)?>

  <a href="<?php echo $data->getUrl();?>" class="product--details-link js-show-product-details"><span>Подробнее</span></a>
  <div class="product-details js-product-details">
    <span class="product-details--close js-hide-product-details"></span>
    <div class="product-details--inner js-product-details-data"></div>
  </div>
</div>