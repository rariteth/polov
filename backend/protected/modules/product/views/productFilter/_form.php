<?php
/* @var BProductFilterController $this */
/* @var BFacetParameter $model */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->textFieldRow($model, 'name', ['class' => 'span2']); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'field_type', BFacetParameter::$FIELD_TYPES, ['class' => 'span2']); ?>

    <?php echo $form->textFieldRow($model, 'parameter', ['class' => 'span2']); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'data_type', BFacetParameter::$DATA_TYPES, ['class' => 'span3']); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'filter_type', BFacetParameter::$FILTER_TYPES, ['class' => 'span3']); ?>

    <?php echo $form->textFieldRow($model, 'alias', ['class' => 'span2']); ?>

    <?php if( $model->filter_type === BFacetParameter::RANGE ) {?>
      <?php echo $this->widget('RelatedItemsWidget', [
        'model' => $model,
        'relation' => 'data',
        'className' => 'FilterRange',
        'attributes' => [
          'from' => ['class' => 'span1'],
          'to' => ['class' => 'span1'],
        ]
      ], true);?>
    <?php }?>

    <?php echo $form->checkBoxRow($model, 'visible');?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>