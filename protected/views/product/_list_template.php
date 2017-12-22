<?php
/**
 * @var ProductController $this
 * @var FActiveRecord|ProductSection $model
 * @var array $_data_
 * @var Banner[] $banners
 */
?>
<?php if( $menu = $this->getMenuBuilder()->getMenuFromCurrentUrl() ) {?>
  <div class="catalogue-tags">
    <?php foreach($menu as $item) {?>
      <a href="<?php echo $item->getUrl();?>" class="tag"><?php echo $item->getLabel();?></a>
    <?php }?>
  </div>
 <?php }?>

<?php if( $model instanceof FActiveRecord && $this->isFirstPage() && (($text = $this->getModelText($model)) || ($text = $this->getText())) ) { ?>
  <div class="text-container vitrine-text"><?php echo $text?></div>
<?php } ?>

<div class="catalogue-sorting catalogue-sorting-top">
  {sorter}

  <div class="catalogue-sorting--item">
    {pager}
  </div>
</div>

{items}

<div class="catalogue-sorting bottom-sorting">
  {pager}
</div>

<?php if( ($text = $this->getBottomText()) && $this->isFirstPage() ) { ?>
  <div class="text-container vitrine-text"><?php echo $text?></div>
<?php } ?>