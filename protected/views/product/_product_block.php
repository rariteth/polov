<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>

<div class="product">
  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader();?></a>
  </div>
  <div class="product--image js-gallery">
    <?php if( $image = $data->getImage() ) { ?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader());?>">
      </a>
    <?php }?>

    <div class="product--params-container">
      <?php if( $size = $data->size()->getLengthWidthMeter() ) {?>
        <div class="product--size"><?php echo $size;?> м</div>
      <?php }?>

      <?php if( $parameters = $data->getParametersTablet() ) {?>
        <div class="product--params">
          <?php echo implode(', ', Arr::getColumn($parameters, 'value')) ?>
          <?php /* foreach($parameters as $parameter) {?>
            <?php echo $parameter->value;?><?php if( end($parameters)->id != $parameter->id ) echo ',' ?>
          <?php } */?>
        </div>
      <?php }?>
    </div>

    <div class="product--icons">
      <?php if( $data->spec ) {?>
        <i class="icon icon_leader"></i>
      <?php }?>
      <?php if( $data->novelty ) {?>
        <i class="icon icon_new"></i>
      <?php }?>
    </div>

      <?php
      $gallery = $data->getImages('gallery');
      if (!empty($gallery))
      {
          if ($image) array_push($gallery, $image);
          $galleryCount = count($gallery);
          $first = array_pop($gallery)
        ?>
        <a class="product--zoom-link js-gallery-item" href="<?php echo $first;?>"><span class="counter"><?php echo (count($gallery));?></span></a>

      <?php foreach($gallery as $item) {?>
        <a class="product--gallery-image js-gallery-item" href="<?php echo $item;?>"></a>
      <?php }?>
    <?php }?>

      <?php if( $data->dump != ProductDump::NOT_AVAILABLE && $data->getPrice() > 0 ) {?>
        <?php
        echo $this->basket->ui->buttonAdd(
                $data,
                ['Купить', 'В корзину'],
                array(
                    'class' => 'product--buy-btn',
                    'data-articul' => CHtml::encode($data->articul),
                    'data-amount' => 1,
                ),
                \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
        );
        ?>
      <?php }?>
  </div>

  <div class="product--footer">

    <?php if( !$data->hide_price ) {?>
      <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
        <div class="product--discount"><?php echo $economy;?>%</div>
      <?php } ?>
      <div class="product--price-group">
        <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
          <div class="product--old-price"><?php echo PriceHelper::price($data->getPriceOld(), '')?></div>
        <?php }?>
        <div class="product--price"><?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>')?></div>
      </div>
    <?php }?>

    <?php echo $this->favorite->ui->buttonAdd($data, 'избранное', array('class' => 'product--fav-btn'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
  </div>
</div>