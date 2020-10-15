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
      image = element.closest('.product, .js-card-animate-parent').find('.js-animate-image');
    }
    $('.js-animate').addInCollection(image);
  }
"));?>

<?php $this->favorite->ui->ajaxUpdate('js-wrapper-favorite-header')?>

<?php if( $this->favorite->isEmpty() ) {?>
  <a class="header__icon header__icon--favorite not-small-mobile" href="<?php echo $this->createUrl('favorite/index')?>" id="js-wrapper-favorite-header"></a>
<?php } else {?>
  <a class="header__icon header__icon--favorites is-active" href="<?php echo $this->createUrl('favorite/index')?>" id="js-wrapper-favorite-header"><span class="header__icon-counter"><?php echo $this->favorite->countAmount()?></span></a>
<?php }?>
