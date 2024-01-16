<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\NewsSection;
/**
 * @var $this NewsController
 * @var $section NewsSection
 * @var $dataProvider FActiveDataProvider
 * @var array $_data_
 */
?>
<div class="news-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="news-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader($section->name)?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="tabs tabs--default news-tabs">
      <?php $this->renderPartial('_navigation', $_data_);?>

      <?php
      /**
       * @var FListView $listView
       */
      $listView = $this->widget('FListView', array(
        'id' => 'product_list',
        'dataProvider' => $dataProvider,
        'itemsTagName' => null,
        'pagerContainerTag' => null,
        'itemView' => '_view',
        'template' => '<div class="news-list publications">{items}</div>{pager}',
        'htmlOptions' => array('class' => ''),
        'enableHistory' => true,
        'ajaxType' => 'POST',
        'pager' => [
          'htmlOptions' => array('class' => 'pager pager--bottom'),
          'class' => 'IASPager',
          'maxButtonCount' => 10,
          'hideMobileCssClass' => 'not-small-mobile',
          'mobileSeparator' => '<li class="page page--separator">...</li>',
        ]
      )); ?>

      <?php /*
      <a class="news-list-more" href="">Показать ещё 100</a>
      */?>

      <?php $this->renderPartial('_navigation_mobile', $_data_);?>

    </div>

  </div>
  <div class="wrapper">
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>
  </div>
</div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('news-critical.css')?>
