<span class="popup--close js-gift-popup-close"></span>
<?php foreach($data->getGifts() as $product) {?>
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