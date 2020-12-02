<?php
/* @var BProductUnitController $this */

use argilla\ext\retailCrm\components\Dictionaries;
use argilla\ext\retailCrm\components\RetailCrmHelper;

/* @var BUnit $model */
/* @var BProductTreeAssignment $assignmentModel */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary(array($model)); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
<tbody>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo RetailCrmHelper::getInstance()->fromElement($form, $model, Dictionaries::getInstance()->getUnitListByTemplate())?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>