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

  <h1 class="h1 bb normal-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <div class="text-container infopage-text-container extended-m">
    <?php echo ViewHelper::insertProductList($model->content, '/info/_info_product_list')?>
  </div>
</div>