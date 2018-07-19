<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var HeaderManager $headerManager
 * @var $bottom_banner Banner
 */
?>
<div class="catalogue-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="attention-block">
    <div class="attention-block--content">
      <?php if (isset($model->brag) && !empty($model->brag)) { echo $model->brag; } else {?>
        Компания Обойма – официальный партнер Marburg. Лучшие условия поставки, склад в Москве.
      <?php } ?>
    </div>
  </div>

  <div class="catalogue-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Обои Architector Balmoral')?></h1>
  </div>

  <div class="catalogue-page--content">
    <main class="group">

      <?php $this->renderPartial('filter/_filters', $_data_);?>

      <section class="main-section">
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
      </section>
    </main>
  </div>

  <?php $this->renderPartial('/_designers')?>
</div>