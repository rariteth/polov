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
<?php $this->favorite->ui->ajaxUpdate(['js-favorite-header', 'js-favorite-mobile-counter'])?>
<div class="header--fav-link" id="js-favorite-header">
  <?php if( !$this->favorite->isEmpty() ) {?>
    <a href="<?php echo $this->createUrl('favorite/index')?>" class="js-animate">
      Избранное <span class="counter">(<?php echo $this->favorite->countAmount()?>)</span>
    </a>
  <?php } else {?>
      Избранное <span class="counter">(0)</span>
  <?php }?>
</div>

<?php if( Yii::app()->request->isAjaxRequest ) {?>
<div style="display: none">
  <li class="fav-item" id="js-favorite-mobile-counter"><a href="<?php echo $this->createUrl('favorite/index')?>">Избранное <span class="counter">(<?php echo $this->favorite->countAmount()?>)</span></a></li>
</div>
<?php }?>