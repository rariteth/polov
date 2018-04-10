<?php
/**
 * @var BTagController $this
 * @var BTag $model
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

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'header'); ?>

    <?php echo $form->urlRow($model, 'url'); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'group', TagModule::$tagGroupList); ?>

    <?php //echo $form->checkBoxRow($model, 'catalog_visible');?>

    <?php //echo $form->checkBoxRow($model, 'selection_visible');?>

    <?php echo $form->checkBoxRow($model, 'small_filter');?>

    <?php echo $form->checkBoxRow($model, 'visible');?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct'])?>

  </tbody>
</table>

<?php if( $this->isUpdate() ) $this->widget('tag.components.BTagItemsWidget', array('model' => $model));?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>