<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<?php $this->compare->ui->ajaxUpdate('js-wrapper-compare-header')?>
<span id="js-wrapper-compare-header">
  <a href="<?php echo $this->createUrl('compare/index')?>" class="header--block header--compare-link css-tooltip compact-tooltip" data-tooltip="Сравнение">
    <?php if( $compareCount = $this->compare->count() ) {?>
      <span class="counter"><?php echo $compareCount;?></span>
    <?php }?>
  </a>
</span>