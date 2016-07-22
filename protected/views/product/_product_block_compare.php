<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>

<div class="product">
  <div class="inner">
    <?php echo $widget->skin['collection']->buttonRemove($data, '', array('class' => 'products-panel--remove'))?>
    <?php if( $image = $data->getImage() ) { ?>
    <a href="<?php echo $data->getUrl()?>" class="product--image">
      <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>">
    </a>
    <?php } ?>
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
    </div>
    <?php if( !empty($data->articul) ) { ?>
      <div class="product--article">арт. <?php echo $data->articul?></div>
    <?php } ?>
    <div class="text-center">
      <div class="inline-block">
        <div class="price">
          <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
        </div>
      </div>

      <div class="inline-block">
        <?php if($data->dump == ProductDump::NOT_AVAILABLE) { ?>
          <?php echo ViewHelper::getFastOrderButton($data, ['class' => 'btn green-contour-btn h33btn w142btn s14 one-click-btn'], 'Оставить заявку'); ?>
        <?php } else { ?>
          <?php echo ViewHelper::getBasketButton($data, array('class' => 'btn green-btn h33btn w142btn s20 buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
        <?php } ?>
      </div>
    </div>
  </div>
</div>