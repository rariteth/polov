<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product">
  <?php if ( true ) { ?>
    <div class="product--availability avail-not">Нет в наличии</div>
  <?php } else if ( true ) { ?>
    <div class="product--availability avail-order">Под заказ</div>
  <?php } else { ?>
    <?php if( PriceHelper::isNotEmpty($data->rating) ) {?>
      <div class="product--rating"><?php echo $data->rating;?></div>
    <?php } ?>
  <?php } ?>

  <?php if( !empty($data->articul) ) {?>
    <div class="product--article"><?php echo $data->articul?></div>
  <?php }?>

  <a href="<?php echo $data->getUrl()?>" class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <img src="/i/sp.gif" alt="<?php echo $data->getHeader()?>" class="js-animate-image js-lazy-pic" data-src="<?php echo $image->pre?>" />
    <?php } ?>
  </a>

  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
  </div>

  <div class="product--icons">
    <span class="icon flag flag-za" data-tooltip="ЮАР"></span>
    <span class="icon sugar polusladkoe" data-tooltip="Полусладкое"></span>
    <?php // polusladkoe, sladkoe, suhoe, polusuhoe ?>
    <span class="icon wine-color red-color" data-tooltip="Красное"></span>
    <?php // red-color, pink-color, white-color ?>
  </div>

  <div class="product--actions">
    <?php if( $data->spec ) { ?>
      <span class="icon leader">Рекомендуем</span>
    <?php } ?>
    <?php if( $data->novelty ) { ?>
      <span class="icon new">Новинка</span>
    <?php } ?>
    <?php if ( $data->discount ) { ?>
      <span class="icon sale">Акция</span>
    <?php } ?>
  </div>

  <?php /* if( $data->dump ) {?>
    <?php echo $data->getDumpName();?>
  <?php } else {?>
    <?php echo $data->getDumpName();?>
  <?php } */ ?>

  <div class="product--price">
    <div class="product-price--label">
      Цена
    </div>
    <div class="group">
      <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
        <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), null)?></div>
      <?php } ?>
      <div class="price"><?php echo PriceHelper::price($data->getPrice(), null)?></div>
    </div>
    <div cpass="product-price--currency">
      руб.
    </div>
  </div>

  <div class="product--buttons">
    <?php echo $this->basket->ui->buttonAdd($data, array('В корзину', 'В корзине'), array('class' => 'product--buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
    <?php // echo $this->basket->ui->buttonAdd($data, array('Оставить заявку', ''), array('class' => 'product--buy-btn avail-not', 'href' => $this->createUrl('order/firstStep')))?>
    <?php echo $this->favorite->ui->buttonAdd($data, array('', ''), array('class' => 'product--fav-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
  </div>
</div>