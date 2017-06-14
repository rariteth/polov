<?php
/* @var BBlogPostController $this */
/* @var BBlogPost $model */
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

  <?php echo $form->dropDownListDefaultRow($model, 'section_id', BBlogSection::listData()); ?>

  <?php echo $form->datePickerRow($model, 'date'); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>
  
  <?php echo $form->textFieldRow($model, 'subcaption'); ?>

  <?php echo $form->dropDownListRow($model, 'author_id', [0 => 'Не установлено'] + BBlogAuthor::listData()) ?>

  <?php echo $form->urlRow($model, 'url'); ?>



  <?php echo $form->textFieldRow($model, 'time_read'); ?>

  <?php echo $form->uploadRow($model, 'blog_post_img')?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'content');?>

  <?php echo $form->checkBoxRow($model, 'main');?>



  <?php echo $form->textFieldRow($model, 'meta_title'); ?>

  <?php echo $form->textAreaRow($model, 'meta_description', ['rows' => 4]);?>

  <?php echo $form->dropDownListRow($model, 'visible', BBlogPost::listStatus());?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>