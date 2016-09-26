<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model|null
 * @var array $_data_
 * @var Banner[] $banners
 * @var Banner[] $left_banners
 * @var FArrayDataProvider $dataProvider
 */
?>
<div class="wrapper">
  <div class="half-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 bb normal-m section-caption"><?php ViewHelper::showHeaderIcon(Arr::get($_data_, 'model'))?><?php echo Yii::app()->meta->setHeader($model->name)?> <span id="header-amount" style="font-size: 24px">(<?php echo $dataProvider->totalItemCount?>)</span></h1>
  <?php ViewHelper::showTypeNavigation(Arr::get($_data_, 'model'))?>
</div>

<?php if( !empty($banners) ) { ?>
  <div class="not-mobile index-action-links extended-m">
    <div class="wrapper group js-catalogue-actions-slider catalogue-actions-slider">
      <?php foreach($banners as $i => $banner) { ?>
      <div class="half-width <?php echo $i % 2 ? 'fl' : 'fr'?>">
        <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt=""></a>
      </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<div class="wrapper">
  <div class="nofloat">
    <aside class="left-aside">

      <?php $this->renderPartial('filter/_filters', $_data_);?>

      <?php if( !empty($left_banners) ) { ?>
        <?php foreach($left_banners as $banner) { ?>
          <?php if( !empty($banner->code) ) {?>
            <?php echo $banner->code;?>
          <?php } else { ?>
            <div class="m20 not-mobile">
              <?php $banner->render();?>
            </div>
          <?php } ?>
        <?php } ?>
      <?php } ?>

      <div class="shop-mini-features">
        <a href="" class="feature">
          <div class="feature--icon">
            <img src="/i/mini-feature-1.png">
          </div>
          <div class="feature--content">
            <div class="feature--caption">Гарантия низких цен</div>
            <div class="feature--text">Скидки и подарки<br>с первой покупки!</div>
          </div>
        </a>

        <a href="" class="feature">
          <div class="feature--icon">
            <img src="/i/mini-feature-2.png">
          </div>
          <div class="feature--content">
            <div class="feature--caption">Бесплатная доставка велосипедов</div>
            <div class="feature--text">по Москве</div>
          </div>
        </a>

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
    </aside>

    <section class="main-section">
      <?php $this->widget('FListView', [
        'id' => 'product_list',
        'itemsCssClass' => 'vitrine catalogue',
        'pagerCssClass' => 'pager fr',
        'columnsCount' => 4,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => $dataProvider,
        'template' => $this->renderPartial('_list_template', $_data_, true),
        'sorterTemplate' => '_sorting',
        'itemView' => $this->getViewTemplate(),
        'ajaxUpdate' => 'left-filter, item-count, header-amount',
        'ajaxVar' => null,
        'enableHistory' => true,
        'ajaxType' => 'post',
        'pager' => [
          'class' => 'IASPager',
          'maxButtonCount' => 5,
        ]
      ]);
      ?>
    </section>
  </div>
</div>

<?php //$this->renderPartial('/product/_reviews')?>


<div class="extended-m">
  <?php //$this->renderPartial('/product/_services')?>
</div>

<?php //$this->renderPartial('/_shop_features')?>

<?php //$this->renderPartial('/product/_seen')?>