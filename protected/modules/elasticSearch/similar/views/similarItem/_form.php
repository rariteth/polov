<?php
/**
* @var \argilla\elasticSearch\similar\controllers\BSimilarController $this
* @var \argilla\elasticSearch\similar\models\BSimilarItem $model
*/
use argilla\elasticSearch\similar\models\BSimilarItem;
Yii::import('backend.modules.product.components.FilterData');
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

  <?php if( $this->isUpdate() ) {?>
    <?php echo $form->radioButtonListRow($model, 'value_type', ['OR' => 'ИЛИ', 'AND' => 'И']); ?>

    <?php //echo $form->textFieldRow($model, 'value'); ?>

    <?php echo $this->widget('RelatedItemsWidget', [
      'model' => $model,
      'relation' => 'value',
      'className' => FilterData::class,
      'attributes' => [
        'value' => ['class' => 'span3'],
      ]
    ], true);?>
  <?php }?>

  <?php echo $form->textAreaRow($model, 'eval_code', ['class' => 'span2', 'hint' => 'Пример: return $value > 10 ? 0 : 1; или return $product[\'dump\'] == 0 ? 0 : 1;']); ?>

  <?php echo $form->checkBoxRow($model, 'visible'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>

