<?php
/* @var BProductParamNameController $this */
/* @var BProductParamName $model */
/* @var BProductParamAssignment $assignmentModel */
?>

<?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

<?php echo $form->textFieldRow($model, 'name'); ?>

<?php echo $form->dropDownListDefaultRow($assignmentModel, $model->filterByAttribute, $model->getFilterModel()->listData(), ['label' => $model->label]); ?>

<?php echo $form->textFieldRow($model, 'key', array('class' => 'span4'));?>