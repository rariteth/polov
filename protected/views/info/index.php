<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase normal-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <div class="text-container infopage-text-container extended-m">
    <?php echo $model->content?>
  </div>
</div>