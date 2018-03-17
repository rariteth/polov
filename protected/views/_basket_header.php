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
      image = element.closest('.product, .js-card-animate-parent').find('.js-animate-image');
    }
    $('.js-animate').addInCollection(image);
  }
"));?>



<?php $this->basket->ui->ajaxUpdate('js-wrapper-basket-header')?>

<div class="header--basket<?php echo !$this->basket->isEmpty() ? ' is-filled' : '' ?>" id="js-wrapper-basket-header">
  <?php if( !$this->basket->isEmpty() ) {?>
    <div class="js-animate">
      <a href="<?php echo $this->createUrl('order/firstStep')?>">
        <span class="header--basket-counter"><?php echo $this->basket->countAmount()?></span>
        Корзина
      </a>
    </div>
  <?php } else {?>
    <div class="js-animate">
      Корзина
    </div>
  <?php }?>
</div>
