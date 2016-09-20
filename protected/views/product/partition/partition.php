<?php
/**
 * @var ProductController $this
 * @var array $_data_
 * @var ProductPartition $model
 * @var ProductCategory $categories
 */
?>

<?php $this->renderPartial('//index/_banners', $_data_)?>

<div class="wrapper">
  <h1 class="h1 bb half-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <?php if($this->beginCache($model->getShowcaseHashPath(), array('duration' => 300))) { ?>
    <?php $this->renderPartial('/index/_showcase', array('showcase' => $this->getShowCase($model->id, 0))); ?>
  <?php $this->endCache(); } ?>

  <?php if( !empty($categories) ) { ?>
    <div class="wrapper level-1-paddings normal-m mobile-m0 mobile-toggler js-mobile-toggler">
      <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

      <div class="brands-carousel mobile-toggler--body">
        <ul class="js-brands-carousel">
          <?php foreach($categories as $category) { ?>
            <?php if( !empty($category->image) ) { ?>
              <li><a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>"><img src="<?php echo $category->image?>" alt="" /></a></li>
            <?php } ?>
          <?php } ?>
        </ul>
        <div class="carousel-prev"></div>
        <div class="carousel-next"></div>
      </div>
    </div>
  <?php } ?>

  <?php if( ($text = $this->getText()) ) { ?>
    <div class="text-container normal-m"><?php echo $text?></div>
  <?php } ?>

</div>