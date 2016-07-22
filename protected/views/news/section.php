<?php
/**
 * @var NewsController $this
 * @var ProductPartition $partition
 * @var NewsSection $section
 * @var NewsSection[] $sections
 * @var FActiveDataProvider $dataProvider
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase normal-m"><?php echo Yii::app()->meta->setHeader($partition->name)?></h1>

  <div class="news-sections-list normal-m">
    <?php foreach($sections as $item) { ?>
      <a<?php echo isset($section) && $section->id == $item->id ? ' class="active"' : ''?> href="<?php echo $this->createUrl('news/section', array('partition' => $partition->url, 'section' => $item->url))?>">
        <?php echo $item->name?>
      </a>
    <?php } ?>
  </div>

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