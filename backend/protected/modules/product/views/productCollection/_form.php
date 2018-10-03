<?php
/* @var BProductCollectionController $this */
/* @var BProductCollection $model */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary(array($model)); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
<tbody>

  <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

  <?php echo $form->structureListRow($model)?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->textFieldRow($model, 'delivery_time', ['class' => 'auto-change']); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php if( !$model->isNewRecord ) echo $form->urlRow($model, 'facetAlias', ['label' => 'Алиас фильтра']); ?>


  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->uploadRow($model, 'img', false)?>
  <?php // echo $form->ckeditorRow($model, 'content');?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

  <?php echo $form->checkBoxRow($model, 'dump');?>

  <?php echo $form->checkBoxRow($model, 'discontinued');?>

  <?php echo $form->checkBoxRow($model, 'without_products');?>

  <?php //echo $form->checkBoxRow($model, 'hide_prices');?>

  <?php echo $form->checkBoxRow($model, 'is_export_yandex');?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>