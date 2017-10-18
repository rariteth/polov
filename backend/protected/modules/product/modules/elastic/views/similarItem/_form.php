<?php
/**
* @var BSimilarController $this
* @var BSimilarItem $model
*/
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>

<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
  <tbody>

  <?php $this->widget('backend.modules.product.components.filterAttributesHelper.FilterAttributesWidget', ['form' => $form, 'model' => $model])?>

  <?php echo $form->textFieldRow($model, 'boost'); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'data_type', BSimilarItem::$DATA_TYPES, ['class' => 'span3']); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'condition_type', BSimilarItem::$CONDITION_TYPES, ['class' => 'span3']); ?>

  <?php echo $form->textFieldRow($model, 'value'); ?>

  <?php echo $form->checkBoxRow($model, 'visible'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>

