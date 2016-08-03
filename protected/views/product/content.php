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

  <h1 class="h1 bb half-m section-caption"><?php ViewHelper::showHeaderIcon(Arr::get($_data_, 'model'))?><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
  <?php if( $model instanceof ProductType) $this->renderPartial('section/_type_menu', array('typeMenu' => $this->getMenuBuilder()->getTypeMenu($model->section->id), 'typeId' => $model->id));?>
</div>

<?php if( !empty($banners) ) { ?>
  <div class="not-mobile index-action-links normal-m">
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

    </aside>

    <section class="main-section">
      <?php $this->widget('FListView', array(
        'id' => 'product_list',
        'itemsCssClass' => 'vitrine catalogue',
        'pagerCssClass' => 'pager fr',
        'columnsCount' => 4,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => $dataProvider,
        'template' => $this->renderPartial('_list_template', $_data_, true),
        'sorterTemplate' => '_sorting',
        'itemView' => $this->getViewTemplate(),
        'ajaxUpdate' => 'left-filter, item-count',
        'ajaxVar' => null,
        'enableHistory' => true,
        'ajaxType' => 'post',
        'pager' => array(
          'class' => 'FLinkPager',
          'maxButtonCount' => 5,
        )));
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