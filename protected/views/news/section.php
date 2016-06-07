<?php
/**
 * @var $this NewsController
 * @var $model NewsSection
 * @var $dataProvider FActiveDataProvider
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase normal-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <?php
  /**
   * @var FListView $listView
   */
    $listView = $this->widget('FListView', array(
      'dataProvider' => $dataProvider,
      'itemView' => '_view',
      'template' => '{items}<div class="gutter-sizer"></div>',
      'htmlOptions' => array('class' => 'news-list js-news-layout'),
      'itemsTagName' => null,
      'pagerCssClass' => 'pager text-center',
    )); ?>

  <div class="normal-m">
    <?php $listView->renderPager()?>
  </div>
</div>