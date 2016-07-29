<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var FActiveDataProvider $actionDataProvider
 * @var Tag[] $tags
 * @var array $_data_
 * @var array $typeMenu
 * @var Banner[] $banners
 * @var Product[] $services
 * @var ProductSection $model
 */
?>
<?php if( $model->id == ProductSection::BIKES_ID ) {?>
  <div class="wrapper categories-list half-m not-mobile">
    <?php foreach($typeMenu as $item) {?>
      <a href="<?php echo $item['normalizedUrl']?>"><?php echo $item['label']?></a>
    <?php }?>
  </div>

  <div class="wrapper categories-list normal-m gray-select only-mobile">
    <select class="js-category-selector h36btn">
      <?php foreach($typeMenu as $item) {?>
        <option value="<?php echo $item['normalizedUrl']?>"><?php echo $item['label']?></option>
      <?php }?>
    </select>
  </div>

  <div class="wrapper half-m">
    <div class="selection-group">

      <?php if( $banners = Banner::model()->active()->getByCurrentUrlAll('catalog_left_selection') ) { ?>
        <div class="link-image js-slideshow">
          <?php foreach($banners as $i => $banner) { ?>
            <?php echo $banner->render();?>
          <?php } ?>
        </div>
      <?php } ?>

      <?php //$this->renderPartial('section/_filters_horizontal', array('filter' => $this->getFilter()))?>
      <?php $this->renderPartial('section/_selection', $_data_);?>
    </div>
  </div>
<?php } else {?>
  <?php if( $banners = Banner::model()->active()->getByCurrentUrlAll('catalog')  ) { ?>
    <div class="not-mobile index-action-links normal-m">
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