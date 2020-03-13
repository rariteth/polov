<?php
/**
 * @var BPartnerFormController $this
 * @var BPartnerForm $model
 * @var BActiveForm $form
*/
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
  <tbody>

    <?php if( $this->isUpdate() ) echo $form->dateTextRow($model, 'date'); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'phone'); ?>

    <?php echo $form->textFieldRow($model, 'email'); ?>

    <?php echo $form->textAreaRow($model, 'comment'); ?>

    <?php echo $form->textAreaRow($model, 'comment_inner'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>