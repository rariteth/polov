<?php
/**
 * @var string $host
 * @var array $product
 */
Yii::import('frontend.share.helpers.PriceHelper');
?>
<?php $url = $host.'/'.$product['url']?>
<div style="text-align: right; font-size: 10px"><?php echo $product['id'];?></div>
<div style="height: 172px; max-height: 172px; padding-bottom: 10px">
  <?php if( !empty($product['image'])) {?>
    <a href="<?php echo $url?>">
      <img src="<?php echo $host.'/'.$product['image']?>" style="max-height: 172px" />
    </a>
  <?php }?>
</div>
<div style="height: 25px; max-height: 25px; font-size: 10px; line-height: 1.2;">
  <a href="<?php echo $url?>" style="color: #4f4f4f; font-size: 10px; text-decoration: none"><?php echo $product['name']?></a>
</div>
<?php /*
<div style="padding: 10px 0 15px">
  <img src="http://kupimvamvino.dev.shogo.ru/f/product/spain.png" alt="Испания" height="14" />
</div>
*/?>
<div style="padding-bottom: 12px; font-size: 11px">
Цена
  <span style="font-size: 15px; color: #000; font-weight: bold; padding: 0 3px"><?php echo PriceHelper::number($product['price'])?></span>
руб.
</div>
<div style="margin-bottom: 7px;">
  <a href="<?php echo $url?>" style="padding: 7px 25px; border: 2px solid #d9d1bf; color: #4f4f4f; text-decoration: none; font-size: 11px;">Купить</a>
</div>
