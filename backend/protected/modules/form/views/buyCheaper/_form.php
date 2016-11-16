<?php
/**
 * @var BBuyCheaperController $this
 * @var BBuyCheaper $model
 * @var BActiveForm $form
*/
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

    <?php echo $form->textFieldRow($model, 'phone'); ?>

    <?php if( $this->isUpdate() ) echo $form->dateTextRow($model, 'date'); ?>

    <?php echo $form->textRow($model, 'articul'); ?>

    <?php echo $form->contentRow($model, 'name', CHtml::link($model->name, $model->url, ['target' => '_blank'])); ?>

    <?php echo $form->textAreaRow($model, 'notice'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>