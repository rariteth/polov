<?php
/**
 * @var BOrderPaymentTypeController $this
 * @var BOrderPaymentType $model
 * @var BActiveForm $form
*/

use argilla\ext\retailCrm\components\Dictionaries;
use argilla\ext\retailCrm\components\RetailCrmHelper;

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

    <?php echo $form->dropDownListDefaultRow($model, 'parent_id', BOrderPaymentType::model()->listData('id', 'name', new CDbCriteria(['condition' => 'parent_id = 0']))); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

    <?php// echo RetailCrmHelper::getInstance()->fromElement($form, $model, Dictionaries::getInstance()->getPaymentListByTemplate()); ?>

    <?php echo $form->ckeditorRow($model, 'notice'); ?>

    <?php echo $form->ckeditorRow($model, 'hint'); ?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>