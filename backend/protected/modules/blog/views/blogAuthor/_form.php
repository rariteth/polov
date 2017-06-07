<?php
/* @var BBlogAuthorController $this */
/* @var BBlogAuthor $model */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', ['id' => $model->getFormId()]);
?>

<?php $this->renderPartial('//_form_buttons', ['model' => $model]);?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
<tbody>

  <?php echo $form->textFieldRow($model, 'position', ['class' => 'span1']); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->uploadRow($model, 'img', false)?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', ['model' => $model]);?>
<?php $this->endWidget(); ?>