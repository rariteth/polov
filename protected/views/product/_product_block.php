<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product">
  <?php if( !empty($data->rating) ) {?>
    <div class="product--rating"><?php echo $data->rating;?></div>
  <?php }?>

  <?php if( !empty($data->articul) ) {?>
    <div class="product--article"><?php echo $data->articul?></div>
  <?php }?>

  <a href="<?php echo $data->getUrl()?>" class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" class="animate-image"/>
    <?php } ?>
  </a>

  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
  </div>

  <div class="product--icons">
    <img src="/i/icon.png" alt="" class="icon" />
    <img src="/i/icon.png" alt="" class="icon" />
    <img src="/i/icon.png" alt="" class="icon" />
    <img src="/i/icon.png" alt="" class="icon" />

    <?php  if( $data->spec ) { ?>
      <span class="leader">ХИТ</span>
    <?php } ?>
    <?php if( $data->novelty ) { ?>
      <span class="new">NEW</span>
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
    <?php echo $this->favorite->ui->buttonAdd($data, array('', ''), array('class' => 'product--fav-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
  </div>

  <div class="product--tags">
    <a href="" class="tag js-ajax-overlay">BA-100 87</a>
    <a href="" class="tag js-ajax-overlay">ST 92</a>
    <a href="" class="tag js-ajax-overlay">RP 90</a>
    <a href="" class="tag js-ajax-overlay">Ещё</a>
  </div>
</div>