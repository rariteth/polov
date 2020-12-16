<?php
/**
 * @var \argilla\modules\abandonedCart\controllers\BAbandonedCartController $this
 * @var \argilla\modules\abandonedCart\models\AbandonedCart $model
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

    <?php echo $form->textFieldRow($model, 'header'); ?>

    <?php echo $form->ckeditorRow($model, 'text'); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'code_id', \argilla\modules\promoCode\models\BPromoCode::listData('id', 'code')) ?>

    <tr class="">
      <th class=""><label for="argilla_modules_abandonedCart_models_BAbandonedCart_code_id" class="required">Время появления<span class="required">*</span></label></th>
      <td><?php echo $form->timeField($model, 'time_show'); ?></td>
    </tr>

    <tr class="">
      <th class=""><label for="argilla_modules_abandonedCart_models_BAbandonedCart_code_id" class="required">Время окончания<span class="required">*</span></label></th>
      <td><?php echo $form->timeField($model, 'time'); ?></td>
    </tr>

    <?php echo $form->checkBoxRow($model, 'enabled'); ?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>