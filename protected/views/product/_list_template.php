<?php
/**
 * @var ProductController $this
 * @var FActiveRecord|ProductSection $model
 * @var array $_data_
 * @var Banner[] $banners
 */
?>

<?php /*
<div class="catalogue-tags">
  <a href="#" class="tag">Популярные</a>
  <a href="#" class="tag">Бордо</a>
  <a href="#" class="tag">Подходят к мясу</a>
  <a href="#" class="tag">С необычным вкусом</a>
  <a href="#" class="tag">Терпкие вина</a>
  <a href="#" class="tag">Для коктейлей</a>
  <a href="#" class="tag">Лучший подарок</a>
  <a href="#" class="tag">С высоким рейтингом 90+</a>
</div>
 */?>

<?php if( $model instanceof FActiveRecord && ($text = $this->getModelText($model)) && $this->isFirstPage() ) { ?>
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