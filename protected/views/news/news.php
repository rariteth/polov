<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
/**
 * @var NewsController $this
 * @var News $model
 * @var News[] $relatedItems
 * @var FArrayDataProvider $relatedProductDataProvider
 */
?>
  <div class="article-content-page">
    <div class="wrapper">
      <?php $this->renderPartial('/_breadcrumbs');?>
    </div>

    <div class="wrapper">
      <h1 class="article-content-page__caption subcaption">
        <?php echo Yii::app()->meta->setHeader($model->name)?>
      </h1>
      <div class="article-content-page__info">
          <?php /* <time class="article-content-page__date" datetime="<?php echo $model->getFormatDate('Y-m-d')?>"><?php echo $model->getFormatDate()?></time> */?>
      <div class="article-content-page__views"><?php echo \argilla\modules\viewCounter\ViewCounter::getInstance($model)->increaseAndGetAmount();?></div>

      </div>
    </div>

    <div class="wrapper">

      <div class="article-content-page__text-container text-container">
        <?php echo $model->content?>
      </div>

      <?php $this->renderPartial('_feedback', $_data_);?>

      <?php $this->renderPartial('_related_products', $_data_);?>

      <?php $this->renderPartial('_related_items', ['model' => $model, 'relatedItems' => $relatedItems]);?>

    </div>

    <nav class="articles-navigation js-articles-nav" style="display: none">
      <span class="articles-navigation__title">Содержание</span>
      <ol></ol>
    </nav>

  </div>
<div class="wrapper">
  <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>
</div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('news-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
