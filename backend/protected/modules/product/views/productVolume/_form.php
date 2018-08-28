<?php
/**
 * @var BProductVolumeController $this
 * @var BProductVolume $model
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

    <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'seoHeader', ['label' => 'h1']); ?>

    <?php if( !$model->isNewRecord ) echo $form->urlRow($model, 'facetAlias', ['label' => 'Алиас фильтра']); ?>

    <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'facetPosition', ['label' => 'Позиция фильтра', 'class' => 'span2']); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>