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


    <p>&nbsp;</p>
    <p>&nbsp;</p>

    <?php $this->renderPartial('_form_services', $_data_);?>
    
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>

  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
