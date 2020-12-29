<?php
/**
 * @var \argilla\modules\review\controllers\ReviewController $this
 * @var FActiveDataProvider $reviewsDataProvider
 */
?>
<div class="reviews-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="reviews-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Отзывы')?>
    </h1>
  </div>

  <div class="wrapper">

    <?php
    $this->widget(FListView::class, [
       'beforeItemsBlock' => '<div class="grid-sizer"></div>',
      'dataProvider' => $reviewsDataProvider,
      'itemView' => '_view',
      'template' => '{items}{pager}',
      'itemsCssClass' => 'reviews-list js-mosaic-reviews',
      'pager' => [
        'htmlOptions' => array('class' => 'pager pager--bottom'),
        'class' => 'IASPager',
        'maxButtonCount' => 10,
        'hideMobileCssClass' => 'not-small-mobile',
        'mobileSeparator' => '<li class="page page--separator">...</li>',
      ]
    ]); ?>

    <?php /*     <a class="reviews-list-more" href="">Показать ещё 100 отзывов</a>     */ ?>
  </div>

</div>

<?php $this->renderPartial('/_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('reviews-critical.css')?>
