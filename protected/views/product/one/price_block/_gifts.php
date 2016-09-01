<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<?php if ( $model->getGifts() ) { ?>
  <a href="#gift-popup" class="green s14 bb gift-link js-gift-link">+ подарок на <?php echo PriceHelper::price($model->getGiftPrice(), ' руб.');?></a>
  <div class="gift-popup" id="gift-popup">
    <span class="popup--close js-gift-popup-close"></span>

    <?php foreach($model->getGifts() as $product) {?>
      <div class="gift">
        <div class="gift--image-block">
          <?php if( $product->articul ) {?>
            <div class="gift--article">арт. <?php echo $product->articul;?></div>
          <?php }?>
          <?php if( $product->image ) {?>
            <a href="<?php echo $product->getUrl();?>"><img src="<?php echo $product->image->pre;?>" alt="" /></a>
          <?php }?>
        </div>
        <div class="gift--info">
          <div class="gift--caption">
            <a href="<?php echo $product->getUrl();?>"><?php echo $product->getHeader();?></a>
          </div>
          <div class="gift--price"><span><?php echo PriceHelper::price($product->getPrice());?></span> руб.</div>
          <div class="s20 bb">Бесплатно</div>
        </div>
      </div>
    <?php }?>
  </div>
<?php } ?>