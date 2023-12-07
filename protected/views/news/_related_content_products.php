<?php
/**
 * @var FArrayDataProvider $relatedContentProductDataProvider
 */
?>

<?php if( $relatedContentProductDataProvider->itemCount > 0 ) {?>
  <?php $this->widget('FListView', [
    'pagerContainerTag' => null,
    'itemsCssClass' => 'vitrine article--vitrine',
    'dataProvider' => $relatedContentProductDataProvider,
    'template' => '{items}',
    'itemView' => '/product/_product_block',
  ]);
  ?>
<?php } ?>

