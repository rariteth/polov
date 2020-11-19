<?php
/**
 * @var \argilla\modules\project\controllers\BProjectController $this
 * @var \argilla\modules\project\models\BProject $model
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

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->urlRow($model, 'url'); ?>

    <?php echo $form->textFieldRow($model, 'position'); ?>

    <?php echo $form->datePickerRow($model, 'date'); ?>

    <?php echo $form->textAreaRow($model, 'description', array('class' => 'span1')); ?>

    <?php echo $form->ckeditorRow($model, 'content'); ?>

    <?php echo $form->uploadRow($model, 'project_img', true, array(), array('class' => 'ProductImageGrid'))?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>