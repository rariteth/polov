<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<?php
$this->basket->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'add') {
    var parent = element.closest('#add-through-popup').data('parent');
    if (parent instanceof Object) {
      image = parent.find('.js-animate-image');
    } else {
      image = element.closest('.product, .js-card-animate-parent').find('.js-animate-image');
    }
    $('.js-animate').addInCollection(image);
  }
"));?>

<?php $this->basket->ajaxUpdate('js-wrapper-basket-header')?>

<span id="js-wrapper-basket-header">
  <?php if( !$this->basket->isEmpty() ) {?>
    <a href="<?php echo $this->createUrl('order/firstStep')?>" class="header--basket" >
      <div class="js-animate">
        <div class="basket-bonus-text"><?php /* В корзину добавлены подарки на сумму 10 000 руб. */?></div>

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
