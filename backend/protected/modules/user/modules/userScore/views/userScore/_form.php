<?php
/**
 * @var BUserScoreController $this
 * @var BUserScore $model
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

    <?php echo $form->dropDownListRow($model, 'user_score_event_id', BUserScoreEvent::listData('id', 'name', new CDbCriteria(['condition' => 'id = '.\argilla\modules\score\components\DaoScore::CORRECTED_BY_MANAGER]))); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'user_id', CHtml::listData(BFrontendUser::model()->findAll(), 'id', 'nameAndLogin')); ?>

    <?php echo $form->textFieldRow($model, 'score'); ?>

    <?php echo $form->textFieldRow($model, 'description'); ?>

    <?php if( $this->isUpdate() ) echo $form->dateTextRow($model, 'date'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>