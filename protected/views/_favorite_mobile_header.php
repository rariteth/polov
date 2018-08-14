<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>

<?php $this->favorite->ui->ajaxUpdate('js-wrapper-favorite-mobile')?>
<span id="js-wrapper-favorite-mobile" class="only-small-mobile">
  <?php if( $this->favorite->isEmpty() ) {?>
    <a class="header--favorites" href="<?php echo $this->createUrl('favorite/index')?>"></a>
  <?php } else {?>
    <a class="header--favorites is-filled" href="<?php echo $this->createUrl('favorite/index')?>"><span class="header--favorites-counter"><?php echo $this->favorite->countAmount()?></span></a>
  <?php }?>
</span>