<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var FArrayDataProvider $filterElementCollectionsDataProvider
 * @var string $filterElementCollectionsCategoryName
 * @var HeaderManager $headerManager
 * @var $bottom_banner Banner
 */
?>
<div class="catalogue-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <?php if (isset($model->brag) && !empty($model->brag)) { ?>
  <div class="attention-block">
    <div class="attention-block--content">
      <?php echo $model->brag; ?>
    </div>
  </div>
  <?php } ?>

  <div class="catalogue-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader(isset($model->header) ? $model->header : $model->name)?></h1>
  </div>

  <div class="catalogue-page--content">
    <main class="group">

      <?php $this->renderPartial('filter/_filters', $_data_);?>

      <section class="main-section">

        <?php if (!empty($collectionsListData)) $this->renderPartial('filter/extra/collections_block', $collectionsListData); ?>

        <?php if (true !== Arr::getValue($_data_, 'noProductList', false)) {?>
          <?php $this->widget('FListView', [
            'id' => 'product_list',
            'pagerContainerTag' => null,
            'itemsCssClass' => 'vitrine vitrine_catalogue '.($this->isTable() ? ' tile-view' : ' line-view'),
            'dataProvider' => $dataProvider,
            'template' => $this->renderPartial('_list_template', $_data_, true),
            'sorterTemplate' => '_sorting',
            'itemView' => $this->getViewTemplate(),
            'ajaxUpdate' => true,
            'enableHistory' => true,
            'ajaxType' => 'POST',
            'pager' => [
              'class' => 'IASPager',
              'maxButtonCount' => 5,
            ]
          ]);
          ?>
        <?php } ?>
      </section>
    </main>
  </div>

  <?php $this->renderPartial('/_designers')?>
</div>