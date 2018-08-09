<?php
/* @var BBuyCheaperRequestController $this */
/* @var BBuyCheaperRequest $model */
/* @var BActiveForm $form */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/**
 * @var $form BActiveForm
 */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId())); ?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->renderRequire(); ?>
<?php echo $form->errorSummary($model); ?>

<table class="detail-view table table-striped table-bordered">
  <tbody>

  <?php echo $form->textFieldRow($model, 'phone'); ?>
  <?php echo $form->textFieldRow($model, 'articul'); ?>
  <?php echo $form->textAreaRow($model, 'content');?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>
