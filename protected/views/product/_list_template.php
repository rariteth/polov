<?php
/**
 * @var ProductController $this
 * @var FActiveRecord|ProductSection $model
 * @var array $_data_
 * @var Banner[] $banners
 */
?>

<?php if( $model instanceof FActiveRecord && ($text = $this->getModelText($model)) && $this->isFirstPage() ) { ?>
  <div class="text-container infopage-text-container extended-m not-mobile"><?php echo $text?></div>
<?php } ?>

  <div class="sort-block sort-block-top group normal-m">
    {sorter}
    {pager}
  </div>

{items}

<div class="sort-block sort-block-bottom group normal-m">
  {pager}
</div>

<?php if( ($text = $this->getBottomText()) && $this->isFirstPage() ) { ?>
  <div class="text-container infopage-text-container extended-m"><?php echo $text?></div>
<?php } ?>
