<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>


<div class="product js-ecommerce-impression" data-ecommerce="<?php echo $this->eeCommerce->json('impression', [$data, $widget->listName]) ?>">
  <?php if( isset($widget->skin['showRemoveFavorite']) ) {?>
    <?php echo $this->favorite->ui->buttonRemove($data, null, ['class' => 'favorite--remove']);?>
  <?php }?>

  <?php if( Yii::app()->user->isCallcenterOperator() ) {?>
    <?php if ( $data->dump == ProductDump::NOT_AVAILABLE ) { ?>
      <!--noindex--><div class="product--availability avail-not">Нет в наличии</div><!--/noindex-->
    <?php } else if ( $data->dump == ProductDump::AVAILABLE_ORDER ) { ?>
      <div class="product--availability avail-order">Под заказ</div>
    <?php } else { ?>
      <div class="product--availability is-avail"> В наличии</div>
      <?php /*if( PriceHelper::isNotEmpty($data->rating) ) {?>
        <div class="product--rating"><?php echo $data->rating;?></div>
      <?php }*/ ?>
    <?php } ?>
    <?php if (Yii::app()->user->isCallcenterOperator() && $data->isProfiable()) { ?>
      <div class="product--icon-profit product--icon-profit_<?php echo $data->getProfit() ?>"><i class="icon-profit--circle"></i></div>
    <?php } ?>
  <?php }?>

  <?php if( $data->getCode() ) {?>
    <div class="product--article"><?php echo $data->getCode()?></div>
  <?php }?>

  <div class="product--image-wrapper">
    <a href="<?php echo $data->getUrl()?>" class="product--image js-ecommerce-click" data-ecommerce="<?php echo $this->eeCommerce->json('click', [$data, $widget->listName]) ?>">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="/i/sp.gif" alt="<?php echo CHtml::encode($data->getHeader())?>" class="js-animate-image js-lazy-pic" data-src="<?php echo $image->pre?>" />
      <?php } ?>
    </a>
    <?php if( $image = $data->getImage() ) { ?>
      <div class="product--gallery js-gallery">
        <a href="<?php echo $image->big?>" class="product--zoom js-gallery-item"></a>
        <?php if( $images = $data->getImages('gallery') ) { ?>
          <div class="product--other-photos">
            <?php foreach($images as $image) { ?>
              <a href="<?php echo $image?>" class="js-gallery-item"></a>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>" class="js-ecommerce-click" data-ecommerce="<?php echo $this->eeCommerce->json('click', [$data, $widget->listName]) ?>">
      <?php echo $data->getHeader()?>
    </a>
  </div>

  <div class="product--icons">

    <?php echo WineHelper::getCountryIcon($data)?>

    <?php echo WineHelper::getSugarIcon($data)?>

    <?php echo WineHelper::getColorIcon($data)?>

  </div>

  <div class="product--actions">
    <?php if( $data->recommendable ) { ?>
      <span class="icon leader">Лидер продаж</span>
    <?php } ?>
    <?php if( $data->novelty ) { ?>
      <span class="icon new">Новинка</span>
    <?php } ?>
    <?php if ( $data->discount ) { ?>
      <span class="icon sale">Акция</span>
    <?php } ?>
  </div>

  <div class="product--bonuses">
    <?php if( $score = $data->getScore() ) {?>
      <?php echo WineHelper::score($score);?> <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product--hint js-ajax-overlay"></a>
    <?php }?>
  </div>

  <div class="product--price">
    <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
      <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), null)?></div>
    <?php } else if( 0 ) { //refs #45274?>
      <div class="product-price--label">
        Цена
      </div>
    <?php }?>
    <div class="group">
      <div class="price"><?php echo PriceHelper::price($data->getPrice(), null)?></div>
    </div>
    <div class="product-price--currency">
      руб.
    </div>
  </div>

  <div class="product--buttons">
    <?php if( true /*$data->dump != ProductDump::NOT_AVAILABLE */) {?>
      <!--noindex-->
      <?php echo $this->basket->ui->buttonAdd($data, ['В корзину', 'В корзине'], [
        'class' => 'product--buy-btn js-ecommerce-add',
        'data-ecommerce' => json_encode($this->eeCommerce->add($data, $widget->listName)),
      ], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
      <!--/noindex-->
    <?php } else {?>
      <?php WineHelper::requestOrderButton($data)?>
    <?php }?>
    <?php echo $this->favorite->ui->buttonAdd($data, array('', ''), array(
      'class' => 'product--fav-btn js-ecommerce-click',
      'data-ecommerce' => json_encode($this->eeCommerce->click($data, $widget->listName)),
    ), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
  </div>

  <?php /*if( $ratingCritics = WineHelper::getRatingCritics($data) ) {?>
    <div class="product--tags">
      <?php foreach($ratingCritics as $ratingCritic) {?>
        <?php WineHelper::renderRatingCritics($ratingCritic)?>
      <?php }?>
    </div>
  <?php }*/?>
</div>
