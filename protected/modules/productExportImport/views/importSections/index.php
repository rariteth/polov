<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductImportController $this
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
  <?php $this->renderPartial('common/_tabs', ['active' => 'importSections']);?>
  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->fileFieldRow($model, 'file', ['label' => 'Загрузить файл']); ?>

        <tr><td colspan="2"><p><?php if($fileUploaded) echo 'Файл загружен и готов к работе'?></p></td></tr>
    </tbody>
  </table>

<?php $this->renderPartial('importSections/_form_buttons', array('model' => $model, 'fileUploaded' => $fileUploaded)); ?>
<?php $this->endWidget(); ?>