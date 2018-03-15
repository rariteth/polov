<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>
<div class="info-page">
  <div class="wrapper wrapper_info">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="info-page--caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

    <div class="text-container">
      <?php echo $model->content?>
    </div>
  </div>
</div>
