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
  </div>

  <div class="info-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
  </div>

  <?php echo $model->content?>
</div>

<?php $this->renderPartial('/_contactsForm') ?>