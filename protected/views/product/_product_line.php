<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product line-view">
  <div class="product--inner">
    <div class="product--first-col">
      <div class="product--icons">
        <?php ViewHelper::showProductIcons($data)?>
      </div>

      <a href="<?php echo $data->getUrl()?>" class="product--image">
        <?php if( $image = $data->getImage() ) { ?>
          <img class="animate-image js-lazy-load-img" src="/i/default.gif" data-src="<?php echo $image->pre?>" data-src-retina="<?php echo $image->big?>" alt="<?php echo $data->getHeader()?>" />
          <noscript><img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" /></noscript>
        <?php } ?>
        <?php ViewHelper::showFakeIcon($data);?>
      </a>
    </div>

    <div class="product--second-col">
      <div class="product--name">
        <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
      </div>

      <div class="product--article">
        <?php if( $article = $data->articul ) { ?>
          <?php echo "арт. ".$article; ?>
        <?php } ?>
      </div>

      <?php // $this->renderPartial('_offers_table', array('offers' => $data->getOffers(), 'data' => $data))?>

      <?php if( ($parameter = $data->getParameterByKey('product_features')) && ($values = $parameter->getValues()) ) { ?>
      <div class="vertical-group product-details--description">
        <?php foreach(array_slice($values, 0, 5) as $variant) { ?>
        <p><?php echo $variant->name?></p>
        <?php } ?>
      </div>
      <?php } ?>

      <?php if( $features = $data->getFeatures() ) { ?>
      <div class="product-details--features">
        <?php foreach($features as $feature) { ?>
        <span class="feature">
          <img src="<?php echo $feature->image?>" alt="<?php echo $feature->name?>" title="<?php echo $feature->name?>" />
        </span>
        <?php } ?>
      </div>
      <?php } ?>
    </div>

    <div class="product--third-col">
      <div class="product--price-block extended-m">
        <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
          <div class="product--icons">
            <div class="discount">
              <div class="discount-percent"><?php echo $economy?>%</div>
              <div class="economy">
                <div class="old-price">
                  <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
                </div>
                экономия <?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), ' руб.')?>
              </div>
            </div>
          </div>
        <?php } ?>
        <div class="group">
          <div class="price">
            <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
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
            </div>
          <?php }?>
        </div>
      </div>

      <div class="product-details--buttons">
        <?php if( $data->isAvailable() ) {?>
          <?php echo ViewHelper::getFastOrderButton($data, array('class' => 'btn green-contour-btn h33btn wide-btn s14 one-click-btn fast-order-show-basket'), 'Купить в 1 клик');?>
        <?php }?>

        <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn w142btn s20 buy-btn', 'href' => $this->createUrl('order/firstStep')))?>

        <?php if( $data->isNotAvailable()) {?>
          <div class="btn gray-btn h33btn static-btn s14">Нет в наличии</div>
        <?php } ?>
      </div>

      <div class="text-center">
        <?php if( $data->isAvailable() && $data->isCreditAvailable() ) { ?>
          <div class="product--credit-link">
            <a href="<?php echo $data->getUrl()?>">Кредит от <?php echo PriceHelper::price($data->getCreditPrice(), ' руб.', '')?></a>
          </div>
        <?php } ?>

        <?php if($data->isRentAvailable()) { ?>
          <div class="product--rent-link">
            <a href="<?php echo $data->getUrl() ?>"
               class="js-rent-button"
               data-id="<?php echo $data->id ?>"
               data-name="<?php echo $data->name ?>"
               data-type="Product"
              >Аренда от <?php echo PriceHelper::price($data->getRentPrice(), ' руб.', '')?></a>
          </div>
        <?php } ?>
      </div>

      <?php /*
      <div class="product-details--buttons">
        <a href="" class="btn credit-btn"><span class="inner">Кредит</span><span class="min-price">от 10 000 руб.</span></a>
        <a href="" class="btn instalments-btn"><span class="inner">Рассрочка</span><span class="min-price">от 10 000 руб.</span></a>
      </div>
        */?>

      <div class="fav-compare-links">
        <?php echo $this->compare->buttonAdd($data, null, array('class' => 'product--compare-link'))?>
        <?php echo $this->favorite->buttonAdd($data, null, array('class' => 'product--fav-link'), FBasket::BT_TOGGLE)?>
      </div>
    </div>
  </div>

  <?php $this->renderPartial('_remainders', array('data' => $data));?>
</div>