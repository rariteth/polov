<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductImportImagesController $this
 * @var \argilla\modules\productExportImport\entity\BImport $model
 * @var BActiveForm $form
 */
?>
<?php //Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget(BActiveForm::class, [
  'id' => $model->getFormId(),
  'action' => $this->createUrl('upload'),
  'enableAjaxValidation' => false
]);
?>

  <h3 class="box-title">Импорт</h3>

<?php echo $form->errorSummary($model); ?>
  <?php $this->renderPartial('common/_tabs', ['active' => 'importImages']);?>
  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->fileFieldRow($model, 'file', ['label' => 'Загрузить файл']); ?>

    </tbody>
  </table>

<?php $this->renderPartial('import/_form_buttons', array('model' => $model, 'fileUploaded' => $fileUploaded)); ?>
<?php $this->endWidget(); ?>