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

  <span id="js-wrapper-favorite-header" class="not-mobile">
    <?php if( $this->favorite->isEmpty() ) {?>
      <a class="header--favorites" href="<?php echo $this->createUrl('favorite/index')?>"></a>
    <?php } else {?>
      <a class="header--favorites is-filled" href="<?php echo $this->createUrl('favorite/index')?>"><span class="header--favorites-counter"><?php echo $this->favorite->countAmount()?></span></a>
    <?php }?>
  </span>
