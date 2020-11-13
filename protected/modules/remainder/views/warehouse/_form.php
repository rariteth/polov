<?php
/**
 * @var \argilla\modules\remainder\controllers\BWarehouseController $this
 * @var \argilla\modules\remainder\models\BWarehouse $model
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

    <?php echo $form->textFieldRow($model, 'position'); ?>

    <?php echo $form->textFieldRow($model, 'sync_id'); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'name_site'); ?>

    <?php echo $form->checkBoxRow($model, 'show_for_user'); ?>

    <?php echo $form->textAreaRow($model, 'address'); ?>

    <?php echo $form->textFieldRow($model, 'time_work'); ?>

    <?php echo $form->textFieldRow($model, 'delivery_days'); ?>

    <?php echo $form->textFieldRow($model, 'contact_person'); ?>

    <?php echo $form->textFieldRow($model, 'phones'); ?>

    <?php echo $form->textFieldRow($model, 'email'); ?>

    <?php echo $form->coordinatesRow($model, 'coordinates'); ?>

    <?php // echo $form->dropDownListDefaultRow($model, 'city_id', City::listData()); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>