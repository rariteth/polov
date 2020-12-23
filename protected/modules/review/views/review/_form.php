<?php
/**
 * @var \argilla\modules\review\controllers\BReviewController $this
 * @var \argilla\modules\review\models\BReview $model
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

    <?php echo $form->datePickerRow($model, 'fDate'); ?>

    <?php echo $form->timeFieldRow($model, 'fTime'); ?>

    <?php echo $form->textFieldRow($model, 'author_name'); ?>

    <?php echo $form->ckeditorRow($model, 'text'); ?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>