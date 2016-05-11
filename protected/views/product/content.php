<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 */
?>

<div class="wrapper">
  <div class="half-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
</div>

<div class="not-mobile index-action-links normal-m">
  <div class="wrapper group">
    <div class="half-width fl">
      <a href=""><img src="/f/images/cat-link-1.jpg" alt=""></a>
    </div>

    <div class="half-width fr">
      <a href=""><img src="/f/images/index-link-1.jpg" alt=""></a>
    </div>
  </div>
</div>

<div class="wrapper">
  <div class="nofloat">
    <aside class="left-aside">

      <?php // $this->renderPartial('_menu', $_data_)?>
      <?php $this->renderPartial('filter/_filters', $_data_);?>

      <?php foreach(Banner::model()->getByCurrentUrlAll('catalog_left') as $banner) {?>
        <?php if( !empty($banner->code) ) {?>
          <?php echo $banner->code;?>
        <?php } else {?>
          <div class="m20">
            <?php echo $banner->render();?>
          </div>
        <?php }?>
      <?php }?>

    </aside>

    <section class="main-section">
      <?php $this->widget('FListView', array(
        'id' => 'product_list',
        'itemsCssClass' => 'vitrine catalogue',
        'pagerCssClass' => 'pager',
        'columnsCount' => 4,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => $dataProvider,
        'template' => $this->renderPartial('_list_template', $_data_, true),
        'sorterTemplate' => '_sorting',
        'itemView' => '_product_block',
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

<div class="extended-m">
  <?php $this->renderPartial('/product/_services')?>
</div>

<?php $this->renderPartial('/_shop_features')?>

<?php $this->renderPartial('/product/_seen')?>