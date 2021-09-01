<?php
/**
 * @var FArrayDataProvider $relatedProductDataProvider
 */
?>

<?php if( $relatedProductDataProvider->itemCount > 0 ) {?>
<section class="vitrine-section">
  <div class="vitrine-section__caption subcaption">Товары из статьи</div>
  <?php $this->widget('FListView', [
    'pagerContainerTag' => null,
    // 'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
    'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll css-mobile-vitrine-slider',
    'dataProvider' => $relatedProductDataProvider,
    'template' => '{items}',
    'itemView' => '/product/_product_block',
  ]);
  ?>

  <a class="vitrine-more only-desktop" href="<?php  echo Yii::app()->controller->createUrl('product/relatedProductsNews', ['url' => $model->url ])?>">Смотреть все<i class="icon"></i></a>
  
</section>
<?php } ?>

