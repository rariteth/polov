<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>

<div class="product">
  <div class="product--content">
    <a class="product--image" href="<?php echo $data->getUrl()?>">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getName())?>" />
      <?php } ?>
    </a>
    <?php if ( $data->dump == ProductDump::NOT_AVAILABLE ) { ?>
      <div class="product--availability">нет в наличии</div>
    <?php } else if ( $data->dump == ProductDump::AVAILABLE_ORDER ) { ?>
      <div class="product--availability">под заказ</div>
    <?php } else { ?>
      <div class="product--availability">в наличии</div>
    <?php }?>
    <div class="product--icons">
      <?php if( $data->action ) { ?>
        <div class="icon icon_discount" title="Акция"></div>
      <?php } ?>
      <?php if( $data->spec ) { ?>
        <div class="icon icon_leader" title="Хит продаж"></div>
      <?php } ?>
      <?php if( $data->novelty ) { ?>
        <div class="icon icon_new" title="Новинка"></div>
      <?php } ?>
      <?php if( $data->free_delivery ) { ?>
        <div class="icon icon_free-delivery" title="Бесплатная доставка"></div>
      <?php } ?>
      <?php if( $data->quick_delivery ) { ?>
        <div class="icon icon_fast-delivery" title="Быстрая доставка"></div>
      <?php } ?>
      <?php if( $data->discount ) { ?>
        <div class="icon icon_best-price" title="Лучшая цена"></div>
      <?php } ?>
    </div>
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>"><?php echo $data->getName();?></a>
    </div>
    <div class="product--footer">
      <div class="product--price-group">
        <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
          <div class="product--old-price"><?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency"><span>₽</span></span>')?></div>
        <?php }?>
        <div class="product--price"><?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>')?></div>
      </div>

      <?php // echo $this->favorite->ui->buttonAdd($data, 'избранное', array('class' => 'product-card--buy-btn'), \argilla\collection\ui\BasketUI::BT_TOGGLE)?>

      <?php if ( $data->dump != ProductDump::NOT_AVAILABLE ) { ?>
        <?php echo $this->basket->ui->buttonAdd($data, ['Купить', 'В корзину'], ['class' => 'product--buy-btn'], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
      <?php }?>
    </div>
  </div>
</div>
