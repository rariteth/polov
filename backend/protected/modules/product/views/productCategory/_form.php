<?php
/* @var BProductCategoryController $this */
/* @var BProductCategory $model */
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

    <?php echo $form->textFieldRow($model, 'position_bikes', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'position_equipment', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'position_repair_parts', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'position_accessories', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'position_cardio', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->urlRow($model, 'url'); ?>

    <?php echo $form->uploadRow($model, 'img', false)?>

    <?php echo $form->uploadRow($model, 'img_popular', false)?>

    <?php echo $form->ckeditorRow($model, 'notice');?>

    <?php echo $form->ckeditorRow($model, 'content');?>

    <?php echo $form->checkBoxRow($model, 'main');?>

    <?php echo $form->checkBoxRow($model, 'popular');?>

    <?php echo $form->checkBoxRow($model, 'warranty');?>

    <?php echo $form->checkBoxRow($model, 'visible');?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>