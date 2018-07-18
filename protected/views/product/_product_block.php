<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>

<div class="product">
  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getName();?></a>
  </div>
  <div class="product--image js-gallery">
    <?php if( $image = $data->getImage() ) { ?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getName());?>">
      </a>
    <?php }?>
    <div class="product--params-container">
      <div class="product--size">0,7x10,05 м</div>
      <div class="product--params">Бумажные, Канада</div>
    </div>
    <div class="product--icons">
      <i class="icon icon_leader"></i>
      <i class="icon icon_new"></i>
    </div>

    <?php if( $gallery = $data->getImages('gallery') ) {?>
      <?php $first = array_pop($gallery) ?>
      <a class="product--zoom-link js-gallery-item" href="<?php echo $first;?>"><span class="counter"><?php echo (count($gallery) + 1);?></span></a>

      <?php foreach($gallery as $item) {?>
        <a class="product--gallery-image js-gallery-item" href="<?php echo $item;?>"></a>
      <?php }?>
    <?php }?>

    <?php echo $this->basket->ui->buttonAdd($data, ['Купить', 'В корзину'], array('class' => 'product--buy-btn'), \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
  </div>

  <div class="product--footer">
    <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
      <div class="product--discount"><?php echo PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice());?>%</div>
    <?php } ?>
    <div class="product--price-group">
      <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
        <div class="product--old-price"><?php echo PriceHelper::price($data->getPriceOld(), '')?></div>
      <?php }?>
      <div class="product--price"><?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>')?></div>
    </div>

    <?php  echo $this->favorite->ui->buttonAdd($data, 'избранное', array('class' => 'product--fav-btn'), \argilla\collection\ui\BasketUI::BT_TOGGLE)?>
  </div>
</div>