<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>

<div class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="caption info-page__caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

    <div class="text-container">
      <?php echo $model->content?>
    </div>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
