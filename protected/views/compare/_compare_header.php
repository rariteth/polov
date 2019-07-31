<?php
/**
 * @var FController $this
 * @var array $_data_
 */
?>

<?php
  $this->compare->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'add') {
    var parent = element.closest('#uniloader-overlay');
    // if (!parent.length) {
    //   parent = element.closest('.daily-offer');
    // }
    if (parent.length) {
      image = parent.find('.js-animate-image:first');
    } else {
      imageParent = element.closest('.product, .js-card-animate-parent');
      image = imageParent.find('.js-animate-image');
    }
    $('#js-wrapper-compare-header').addInCollection(image);
  }
"));?>

<?php $this->compare->ui->ajaxUpdate('js-wrapper-compare-header')?>

<?php if( $this->compare->count() ) { ?>
  <a class="item item--compare item--active" href="<?php echo $this->createUrl('compare/index')?>" id="js-wrapper-compare-header">
    <span class="item__counter"><?php echo $this->compare->count()?></span>
  </a>
<?php } else { ?>
  <a class="item item--compare" href="<?php echo $this->createUrl('compare/index')?>" id="js-wrapper-compare-header"></a>
<?php } ?>
