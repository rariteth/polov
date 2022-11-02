<?php
/* @var BUrlMenuController $this */
/* @var BUrlMenu $model */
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
  <?php echo $form->textFieldRow($model, 'name'); ?>
  
  <?php echo $form->textFieldRow($model, 'url'); ?>

  <?php if( $this->isUpdate() ) { ?>
    <?php echo $form->relatedItemsRow($model, 'sitemapMenuItem', [
      'position' => ['class' => 'span1', 'label' => 'Позиция', 'columnClass' => 'col-md-1'],
      'name' => ['class' => 'span2', 'label' => 'Название', 'columnClass' => 'col-md-4'],
      'url' => ['label' => 'Url', 'class' => 'span2', 'columnClass' => 'col-md-6'],
    ]) ?>
  <?php } ?>
  
  <?php echo $form->checkBoxRow($model, 'visible'); ?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>