<?php
/**
 * @var ProductController $this;
 * @var Product $data;
 * @var integer $index;
 */
?>
<div class="product">
  <?php if( $image = $data->getImage() ) { ?>
    <a class="product__image" href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>">
      <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader());?>">
    </a>
  <?php }?>
  <div class="product__icons action-icons">
    <?php $this->renderPartial('/product/components/icons', ['data' => $data, 'limit' => 4]);?>
  </div>
  <div class="product__content">
    <div class="product__name">
      <a href="<?php echo $this->curcity['url']?><?php echo $data->getUrl()?>"><?php echo $data->getHeader();?></a>
    </div>
    <div class="product__controls">
      <div class="product__actions">
        <?php if( empty($widget->skin['isFavorite']) ) {?>
          <?php echo $this->favorite->ui->buttonAdd($data, '', array('class' => 'item item--favorite'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
        <?php }?>
        <?php if( empty($widget->skin['isCompare']) ) {?>
          <?php echo $this->compare->ui->buttonAdd($data, '', array('class' => 'item item--compare'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
        <?php }?>
        <?php if( $image = $data->getImage() ) { ?>
          <a class="item item--zoom js-ajax-overlay"
             href="#quick-view-popup"
             data-ajax-url="<?php echo $this->curcity['url']?><?php echo $data->getUrl() ?>"
             data-replase="quick-view-data"
             data-all-update="0"
             data-event="click"
             data-event-name="clicktel"
          ></a>
          <?php /* <a class="item item--zoom" href="/f/product-4.jpg" data-fancybox></a>*/?>
        <?php }?>
      </div>
      <div class="product__price-container">
        <div class="product__price">
          <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
            <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), ' руб.')?></div>
          <?php }?>
          <div class="price"><?php echo PriceHelper::price($data->getPrice(), ' руб.')?></div>
        </div>
        <div class="product__unit">
          / <?php echo $data->unit_in_pack ? ViewHelper::unit($data->unit_in_pack) : ViewHelper::unit($data->unit);?>
        </div>
      </div>
      <div class="product__buy-block">
        <div class="spinner js-spinner-calc">
          <button class="spinner__control spinner__control--down js-spinner-calc-down"></button>
          <?php echo $this->basket->ui->inputAmountButtonAdd('.js-cart-basket-button'.$index, [
            'id' => 'related-amount'.$index,
            'class' => 'inp',
            'data-min-value' => $data->min_order_count,
          ],
            $data->min_order_count > $data->getProperty('amount', 1) ? $data->min_order_count : $data->getProperty('amount', 1)
          )?>
          <button class="spinner__control spinner__control--up js-spinner-calc-up"></button>
        </div>
        <?php /*
          <div class="spinner js-spinner">
            <button class="spinner__control spinner__control--down js-spinner-down"></button>
            <input type="text" class="inp" value="<?php echo $data->getProperty('amount', 1);?>">
            <button class="spinner__control spinner__control--up js-spinner-up"></button>
          </div>
          */?>
        <?php echo $this->basket->ui->buttonAdd(
          $data,
          ['Купить', 'В корзину'],
          array(
            'class' => 'product__buy-button '.'js-cart-basket-button'.$index,
            'data-articul' => CHtml::encode($data->articul),
          ),
          \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
        );?>
      </div>
    </div>
  </div>
</div>
