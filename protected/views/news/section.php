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
/*          'itemsContainer' => '.publications',
          'showButtonNextAfter' => 0*/
        ]
      )); ?>

      <?php /*
      <a class="news-list-more" href="">Показать ещё 100</a>
      */?>
      <?php /*
      <div class="pager pager--bottom">
        <ul>
          <li class="previous"><a href=""></a></li>
          <li class="page"><a href="">1</a></li>
          <li class="page active"><a href="">2</a></li>
          <li class="page not-small-mobile"><a href="">3</a></li>
          <li class="page not-small-mobile"><a href="">4</a></li>
          <li class="page not-small-mobile"><a href="">5</a></li>
          <li class="page page--separator">...</li>
          <li class="page"><a href="">12</a></li>
          <li class="next"><a href=""></a></li>
        </ul>
      </div>
        */?>

      <?php $this->renderPartial('_navigation_mobile', $_data_);?>

    </div>

  </div>

</div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('news-critical.css')?>
