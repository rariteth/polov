<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<?php
$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'add') {
    var parent = element.closest('#add-through-popup').data('parent');
    if (parent instanceof Object) {
      image = parent.find('.js-animate-image');
    } else {
      image = element.closest('.product, .product-card--main').find('.js-animate-image');
    }
    $('#js-favorite-header').addInCollection(image);
  }
"));?>
<?php $this->favorite->ui->ajaxUpdate('js-favorite-header')?>
<div class="header--fav-link" id="js-favorite-header">
  <?php if( !$this->favorite->isEmpty() ) {?>
    <a href="<?php echo $this->createUrl('favorite/index')?>" class="js-animate">
      Избранное <span class="counter">(<?php echo $this->favorite->countAmount()?>)</span>
    </a>
  <?php } else {?>
    <div class="header--basket-link js-animate">
      Избранное <span class="counter">(0)</span>
    </div>
  <?php }?>
</div>