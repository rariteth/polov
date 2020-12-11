<?php
/**
 * @var $this BContactController
 * @var $model BContact
 * @var $form BActiveForm
 * @var array $_data_
 */

Yii::app()->breadcrumbs->show();

$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));

$this->renderPartial('//_form_buttons', array('model' => $model));
echo $form->errorSummary($model);
echo $form->renderRequire();
?>

<table class="detail-view table table-striped table-bordered">
<tbody>

  <?php echo $form->dropDownListDefaultRow($model, 'parent', BContact::listData('id', 'name', new CDbCriteria(['condition' => 'parent <= 0']))); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->textFieldRow($model, 'position', ['class' => 'span1']); ?>

  <?php if( $model->isNewRecord || empty($model->parent) ) echo $form->textFieldRow($model, 'sysname'); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->coordinatesRow($model, 'coordinates');?>

  <?php echo $form->textAreaRow($model, 'address'); ?>

  <?php echo $form->textAreaRow($model, 'work_time'); ?>

  <?php echo $form->ckeditorRow($model, 'notice'); ?>

  <?php echo $form->ckeditorRow($model, 'parking'); ?>

  <?php echo $form->uploadRow($model, 'img', false); ?>

  <?php echo $form->uploadRow($model, 'img_big', false); ?>

  <?php echo $form->textareaRow($model, 'map'); ?>

  <?php echo $form->textareaRow($model, 'mobile_map'); ?>

  <?php echo $form->uploadRow($model, 'contact_image'); ?>

  <?php $this->renderPartial('_content_groups', $_data_)?>
</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>
