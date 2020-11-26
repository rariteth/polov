<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<a class="item" href="<?php echo $data->getUrl();?>" target="_blank">
  <div class="item__image">
    <img src="<?php echo $data->image->pre;?>" alt="">
  </div>
  <div class="item__content">
    <div class="item__name">
      <?php echo $data->getHeader();?>
    </div>
    <div class="item__price-block">
      <div class="item__old-price"><?php echo PriceHelper::price($data->getPrice(), ' руб.');?></div>
      <div class="item__price">Бесплатно</div>
    </div>
  </div>
  <?php /* <div class="item__amount">x2</div> */ ?>
</a>