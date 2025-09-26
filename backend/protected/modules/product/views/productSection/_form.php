<?php
/* @var BProductSectionController $this */
/* @var BProductSection $model */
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

  <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'seoHeader', ['label' => 'h1']); ?>

  <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'seoTemplate', ['label' => 'шаблон h1']); ?>

  <?php echo $form->textFieldRow($model, 'name_xml_advert'); ?>
  <?php echo $form->dropDownListRow($model, 'cities', BContact::model()->listData('id', 'name', new CDbCriteria(array
  ('condition' => 'visible = 1'))), ['multiple' => 'true', 'empty' => 'Не выбрано']); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->structureListRow($model)?>

  <?php echo $form->uploadRow($model, 'img', false)?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'delivery');?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>