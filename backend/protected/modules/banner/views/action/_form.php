<?php
/**
 * @var $this BActionController
 * @var $model BAction
 * @var $form BActiveForm
 */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php $form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId())); ?>
<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
<tbody>

  <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->dropDownListRow($model, 'partition_id', BProductPartition::listData()); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->uploadRow($model, 'img', false); ?>

  <?php echo $form->relatedItemsRow($model, 'periods', array(
    'position' => array('class' => 'span1'),
    'date_from' => array('tag' => 'date', 'format' => 'dd.mm.yy 00:00:00'),
    'date_to' => array('tag' => 'date', 'format' => 'dd.mm.yy 23:59:59'),
    'name' => array('class' => 'span3', 'label' => 'Примечание'),
  ))?>

  <?php echo $form->textFieldRow($model, 'timer_until', array('class' => 'span2')); ?>

  <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct'])?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'content');?>

  <?php echo $form->checkBoxRow($model, 'visible'); ?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>