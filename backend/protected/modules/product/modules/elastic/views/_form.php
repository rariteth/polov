<?php
/**
* @var BSimilarController $this
* @var BSimilar $model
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

  <?php echo $form->textFieldRow($model, 'position'); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->textFieldRow($model, 'tab_name'); ?>

  <?php echo $form->checkBoxRow($model, 'for_operator_only'); ?>

  <?php $form->widget('SimilarItemWidget', [
    'modelName' => 'BSimilarItem',
    'modelAttribute' => 'parent',
    'modelId' => $model->id,
    'urlRoute' => 'BSimilarItem',
    'urlCreate' => $this->createUrl('//product/elastic/similarItem/create', ['BSimilarItem' => Yii::app()->request->getQuery('BSimilarItem', ['parent' => $model->id]), 'popup' => true]),
  ]);?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>

