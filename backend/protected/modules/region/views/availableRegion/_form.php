<?php
/**
 * @var TreeRegionController $this
 * @var BAvailableRegion $model
 * @var string $path
 */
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

    <?php echo $form->contentRow($model, 'cityName', $model->getCityName());?>

    <?php echo $form->checkBoxRow($model, 'show_default');?>

    <?php echo $form->checkBoxRow($model, 'visible');?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>