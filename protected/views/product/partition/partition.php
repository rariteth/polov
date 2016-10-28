<?php
/**
 * @var ProductController $this
 * @var array $_data_
 * @var ProductPartition $model
 * @var ProductCategory $categories
 */
?>

<?php $this->renderPartial('//index/_banners', $_data_)?>

<div class="light-gray-body">
  <div class="wrapper">
    <?php /*
    <div class="shop-mini-features line normal-m">
      <div class="feature">
        <div class="feature--icon">
          <img src="/i/mini-feature-1.png">
        </div>
        <div class="feature--content">
          <div class="feature--caption">Гарантия низких цен</div>
          <div class="feature--text">Скидки и подарки<br>с первой покупки!</div>
        </div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/mini-feature-2.png">
        </div>
        <div class="feature--content">
          <div class="feature--caption">Бесплатная доставка велосипедов</div>
          <div class="feature--text">по Москве</div>
        </div>
      </div>

      <a href="" class="feature">
        <div class="feature--icon">
          <img src="/i/mini-feature-3.png">
        </div>
        <div class="feature--content">
          <div class="feature--caption">Доставка по всей России</div>
          <div class="feature--text">Со скидкой или<br>наложенным платежом</div>
        </div>
      </a>

      <a href="" class="feature">
        <div class="feature--icon">
          <img src="/i/mini-feature-4.png">
        </div>
        <div class="feature--content">
          <div class="feature--caption">Крупнейший веломагазин в Москве</div>
          <div class="feature--text">600 кв. м велосипедов</div>
        </div>
      </a>

      <a href="" class="feature">
        <div class="feature--icon">
          <img src="/i/mini-feature-5.png">
        </div>
        <div class="feature--content">
          <div class="feature--caption">Статьи<br>и полезные видео</div>
        </div>
      </a>
    </div>
   */ ?>

    <h1 class="h1 bb half-m" style="padding-top: .75rem"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

    <?php if($this->beginCache($model->getShowcaseHashPath(), array('duration' => 300))) { ?>
      <?php $this->renderPartial('/index/_showcase', array('showcase' => $this->getShowCase($model->id, 0))); ?>
    <?php $this->endCache(); } ?>
  </div>
</div>

<div class="wrapper">
  <?php if( !empty($categories) ) { ?>
    <div class="wrapper level-1-paddings normal-m mobile-m0 mobile-toggler js-mobile-toggler">
      <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

      <div class="brands-carousel mobile-toggler--body" id="js-brands-carousel-tmpl">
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

<?php ViewHelper::showBottomPartitionTextBlock($this, $model);?>