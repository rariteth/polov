<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var FActiveDataProvider $actionDataProvider
 * @var array $selectionTagsMenu
 * @var array $_data_
 * @var array $typeMenu
 * @var Banner[] $banners
 * @var Product[] $services
 * @var ProductSection $model
 */
?>
<?php if( $model->id == ProductSection::BIKES_ID ) {?>

  <?php $this->renderPartial('section/_type_menu', array('typeMenu' => $typeMenu));?>

  <div class="wrapper half-m">
    <div class="selection-group">

      <?php if( $banners = Banner::model()->active()->getByCurrentUrlAll('catalog_left_selection') ) { ?>
        <div class="link-image js-slideshow">
          <?php foreach($banners as $i => $banner) { ?>
            <?php $banner->render();?>
          <?php } ?>
        </div>
      <?php } ?>
      <?php $this->renderSelectionBlock(['selectionTagsMenu' => $selectionTagsMenu])?>
    </div>
  </div>
<?php } else {?>
  <?php if( $banners = Banner::model()->active()->getByCurrentUrlAll('catalog')  ) { ?>
    <div class="not-mobile index-action-links extended-m">
      <div class="wrapper group">
        <?php foreach($banners as $i => $banner) { ?>
          <div class="half-width <?php echo $i % 2 ? 'fl' : 'fr'?>">
            <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt=""></a>
          </div>
        <?php } ?>
      </div>
    </div>
  <?php } ?>
<?php }?>