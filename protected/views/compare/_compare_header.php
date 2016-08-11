<?php
/**
 * @var ProductController $this
 * @var Product $data
 */
?>
<?php $this->compare->ajaxUpdate('js-wrapper-compare-header')?>
<span id="js-wrapper-compare-header">
  <a href="<?php echo $this->createUrl('compare/index')?>" class="header--block header--compare-link">
    <?php if( $compareCount = $this->compare->count() ) {?>
      <span class="counter"><?php echo $compareCount;?></span>
    <?php }?>
  </a>
</span>