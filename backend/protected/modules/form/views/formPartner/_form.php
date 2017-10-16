<?php
/**
 * @var BFormPartnerController $this
 * @var BFormPartner $model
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
    <?php echo $form->dateTextRow($model, 'created_at') ?>
    <?php echo $form->textFieldRow($model, 'orgname'); ?>
    <?php echo $form->textFieldRow($model, 'phone') ?>
    <?php echo $form->textFieldRow($model, 'email') ?>
    <?php echo  $form->textFieldRow($model, 'domain')?>
    <?php echo $form->textFieldRow($model, 'business') ?>
    <?php echo $form->textFieldRow($model, 'region') ?>
    <?php echo $form->textFieldRow($model, 'name') ?>
    <?php echo $form->textFieldRow($model, 'office_position') ?>
    <?php echo $form->textAreaRow($model, 'comment') ?>
    <?php echo $form->checkBoxRow($model, 'visible') ?>
    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>