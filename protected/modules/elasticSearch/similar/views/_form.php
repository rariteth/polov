<?php
/**
* @var argilla\elasticSearch\similar\controllers\BSimilarController $this
* @var argilla\elasticSearch\similar\models\BSimilar $model
*/
use argilla\elasticSearch\similar\models\BSimilarItem;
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

  <?php $form->widget(\argilla\elasticSearch\similar\SimilarItemWidget::class, [
    'modelName' => BSimilarItem::class,
    'modelAttribute' => 'parent',
    'modelId' => $model->id,
    'urlRoute' => BSimilarItem::class,
    'urlCreate' => $this->createUrl('//elasticSearch/similarItem/create', [CHtml::modelName(BSimilarItem::class) => Yii::app()->request->getQuery(CHtml::modelName(BSimilarItem::class), ['parent' => $model->id]), 'popup' => true]),
  ]);?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>

