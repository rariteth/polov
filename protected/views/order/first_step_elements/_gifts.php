<?php if( $gifts = ViewHelper::getBasketGiftList() ) {?>
  <div class="h3 normal-m">Ваши подарки общей стоимостью <?php echo PriceHelper::price(ViewHelper::getBasketGiftSum(), ' руб.');?></div>
  <div class="level-1-paddings">
    <div class="basket-gifts">
      <?php foreach($gifts as $product) {?>
        <div class="gift">
          x<?php echo ViewHelper::getBasketGiftAmount($product->id);?>
          <?php if( $product->image ) {?>
            <div class="gift--image">
              <a href="<?php echo $product->getUrl();?>"><img src="<?php echo $product->image->pre;?>" alt="" /></a>
            </div>
          <?php }?>
          <div class="gift--caption">
            <a href="<?php echo $product->getUrl();?>"><?php echo $product->getHeader();?></a>
          </div>
          <?php if( $product->articul ) {?>
            <div class="gift--article">арт. <?php echo $product->articul;?></div>
          <?php }?>
          <div class="gift--price"><span><?php echo PriceHelper::price($product->getPrice());?></span> руб.</div>
          <div class="s24 bb">Бесплатно</div>
        </div>
    <?php }?>
    </div>
  </div>
<?php }?>