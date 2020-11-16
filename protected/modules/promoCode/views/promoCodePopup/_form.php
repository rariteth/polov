<?php
/**
 * @var BPromoCodePopupController $this
 * @var BPromoCodePopup $model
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

    <?php echo $form->textFieldRow($model, 'promocode'); ?>

    <?php echo $form->textAreaRow($model, 'notice', ['rows' => 12]); ?>

    <?php echo $form->checkBoxRow($model, 'active'); ?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>