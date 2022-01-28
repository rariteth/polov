<?php
/**
 * @var BQuestionFormController $this
 * @var BQuestionForm $model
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

    <?php if(!$model->getIsNewRecord()) echo $form->contentRow($model, 'date', $model->date); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'phone'); ?>
    
    <?php echo $form->textFieldRow($model, 'count'); ?>
    
    <?php echo $form->textRow($model, 'productInfo'); ?>

    <?php //echo $form->textFieldRow($model, 'email'); ?>

    <?php //echo $form->textAreaRow($model, 'category'); ?>

    <?php //echo $form->textAreaRow($model, 'question'); ?>

    <?php echo $form->checkBoxRow($model, 'viewed'); ?>

    <?php //if(!$model->getIsNewRecord()) echo $form->contentRow($model, 'url', $model->url); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>