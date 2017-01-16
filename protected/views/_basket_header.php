<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<?php $this->basket->ui->ajaxUpdate('js-wrapper-basket-header')?>

<span id="js-wrapper-basket-header">
  <?php if( !$this->basket->isEmpty() ) {?>
  <?php $giftSum = ViewHelper::getBasketGiftSum()?>
    <a href="<?php echo $this->createUrl('order/firstStep')?>" class="header--basket<?php ViewHelper::echoIfNotEmpty($giftSum, ' with-gift')?>" >
      <div class="js-animate">
        <?php if( $giftSum = ViewHelper::getBasketGiftSum() ) {?>
          <div class="basket-bonus-text">В корзину добавлены подарки на сумму <?php echo PriceHelper::price($giftSum, ' руб.');?></div>
        <?php }?>

        <div class="basket-text">
          <div class="basket-counter"><?php echo $this->basket->countAmount()?></div>
           <?php echo Utils::plural($this->basket->countAmount(), 'товар,товара,товаров');?>
          на сумму <?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?>
        </div>
      </div>
    </a>
  <?php } else {?>
    <div class="header--basket empty text-center">
      <div class="js-animate">
        Ваша корзина пуста
      </div>
    </div>
  <?php }?>
</span>
