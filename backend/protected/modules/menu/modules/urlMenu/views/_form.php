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

  <?php echo $form->textFieldRow($model, 'pattern'); ?>

  <?php echo $form->checkBoxRow($model, 'regular_expression'); ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php if( $this->isUpdate() ) { ?>
    <?php echo $form->relatedItemsRow($model, 'urlMenuItem', [
      'position' => ['class' => 'span1', 'label' => 'Позиция'],
      'name' => ['class' => 'span2', 'label' => 'Название'],
      'url' => ['label' => 'Url', 'class' => 'span2'],
    ]) ?>
  <?php } ?>

  <?php echo $form->dropDownListRow($model, 'location', BUrlMenu::$location); ?>

  <?php echo $form->checkBoxRow($model, 'visible'); ?>

</tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>