<?php
/* @var BProductTypeController $this */
/* @var BProductType $model */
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

  <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'parent_id', $model->getParentListData())?>

  <?php echo $form->uploadRow($model, 'img', false)?>

  <?php echo $form->uploadRow($model, 'icon', false)?>

  <?php echo $form->textFieldRow($model, 'icon_frame')?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'filter_notice');?>

  <?php echo $form->textFieldRow($model, 'market_category'); ?>

  <?php if( $this->isUpdate() ) { ?>
    <?php echo $form->relatedItemsRow($model, 'typeMenu', [
      'position' => ['class' => 'span1', 'label' => 'Позиция'],
      'name' => ['class' => 'span2', 'label' => 'Название'],
      'url' => ['label' => 'Url', 'class' => 'span2'],
    ]) ?>
  <?php } ?>

  <?php echo $form->checkBoxRow($model, 'show_collection_menu');?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>