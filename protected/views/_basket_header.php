<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<?php
$this->basket->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'add') {
    var parent = element.closest('#add-through-popup').data('parent');
    if (parent instanceof Object) {
      image = parent.find('.js-animate-image');
    } else {
      image = element.closest('.product, .js-card-animate-parent').find('.animate-image');
    }
    $('#js-wrapper-basket-header').addInCollection(image);
  }
"));?>

<?php $this->basket->ui->ajaxUpdate('js-wrapper-basket-header')?>

<div id="js-wrapper-basket-header">
  <?php if( !$this->basket->isEmpty() ) {?>
    <a href="<?php echo $this->createUrl('order/firstStep')?>" class="header--basket-link js-animate">
      Корзина <span class="counter">(<?php echo $this->basket->countAmount()?>)</span>
    </a>
  <?php } else {?>
    <div class="header--basket-link js-animate">
      Корзина <span class="counter">(0)</span>
    </div>
  <?php }?>
</div>