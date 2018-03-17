<?php
/* @var $this BBannerController */
/* @var $model BBanner */
/* @var $form BActiveForm */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php $form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId())); ?>
<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
<tbody>

  <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

  <?php echo $form->dropDownListRow($model, 'location', BannerModule::$bannerLocations); ?>

  <?php //echo $form->dropDownListDefaultRow($model, 'group', BannerModule::$bannerGroups); ?>

  <?php echo $form->textFieldRow($model, 'title'); ?>

  <?php echo $form->textFieldRow($model, 'url'); ?>

  <?php echo $form->uploadRow($model, 'img', false); ?>

  <?php echo $form->uploadRow($model, 'img_mobile', false); ?>

  <?php echo $form->relatedItemsRow($model, 'periods', array(
    'position' => array('class' => 'span1'),
    'date_from' => array('tag' => 'date', 'format' => 'dd.mm.yy 00:00:00'),
    'date_to' => array('tag' => 'date', 'format' => 'dd.mm.yy 23:59:59'),
    'name' => array('class' => 'span3', 'label' => 'Примечание'),
  ))?>

  <?php echo $form->textAreaRow($model, 'code'); ?>

  <?php echo $form->textAreaRow($model, 'pagelist', array('hint' => '* - любое значение')); ?>

  <?php echo $form->textAreaRow($model, 'pagelist_exc', array('hint' => '* - любое значение')); ?>

  <?php echo $form->checkBoxRow($model, 'new_window'); ?>

  <?php echo $form->checkBoxRow($model, 'visible'); ?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>