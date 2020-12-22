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

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->autocompleteRow($model, 'country'); ?>

    <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'seoHeader', ['label' => 'h1']); ?>

    <?php echo $form->urlRow($model, 'url'); ?>

    <?php if( !$model->isNewRecord ) echo $form->urlRow($model, 'facetAlias', ['label' => 'Алиас фильтра']); ?>

    <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'facetPosition', ['label' => 'Позиция фильтра', 'class' => 'span2']); ?>

    <?php echo $form->uploadRow($model, 'img', false)?>

    <?php //echo $form->uploadRow($model, 'img_popular', false)?>

    <?php echo $form->ckeditorRow($model, 'notice');?>

    <?php echo $form->ckeditorRow($model, 'content');?>

    <?php //echo $form->checkBoxRow($model, 'main');?>

    <?php echo $form->checkBoxRow($model, 'popular');?>

    <?php echo $form->checkBoxRow($model, 'free_delivery');?>

    <?php echo $form->checkBoxRow($model, 'visible');?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>