<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>

<div class="product">
  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>">
      <?php echo $data->getName();?>
    </a>
  </div>

  <div class="product--image js-gallery">
    <?php if( $image = $data->getImage() ) { ?>
      <a href="<?php echo $data->getUrl()?>">
        <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getName())?>" />
      </a>
    <?php } ?>

    <div class="product--params-container">
      <div class="product--size">0,7x10,05 м</div>
      <div class="product--params">Бумажные, Канада</div>
    </div>

    <?php // Ссылка на увеличенное основное фото ?>
    <a class="product--zoom-link js-gallery-item" href="<?php echo $image?>"><span class="counter">20</span></a>
    <?php // Ссылки на остальные увеличенные изображения из галереи, если есть ?>
    <a class="product--gallery-image js-gallery-item" href="<?php echo $image?>"></a>
    <a class="product--gallery-image js-gallery-item" href="<?php echo $image?>"></a>
    <a class="product--gallery-image js-gallery-item" href="<?php echo $image?>"></a>

    <?php if ( $data->dump != ProductDump::NOT_AVAILABLE ) { ?>
      <?php echo $this->basket->ui->buttonAdd($data, ['Купить', 'В корзину'], ['class' => 'product--buy-btn'], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
    <?php }?>
  </div>

  <?php /* if ( $data->dump == ProductDump::NOT_AVAILABLE ) { ?>
    <div class="product--availability">нет в наличии</div>
  <?php } else if ( $data->dump == ProductDump::AVAILABLE_ORDER ) { ?>
    <div class="product--availability">под заказ</div>
  <?php } else { ?>
    <div class="product--availability">в наличии</div>
  <?php } */ ?>
  <?php /*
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
  */ ?>

  <div class="product--footer">
    <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
      <div class="product--discount">28%</div>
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
