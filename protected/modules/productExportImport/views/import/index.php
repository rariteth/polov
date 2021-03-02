<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductExportImport $this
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
  <ul class="nav nav-tabs">
    <li class=""><a href="<?php echo $this->createUrl('export'); ?>" aria-expanded="false">Экспорт</a></li>
    <li class="active"><a href="<?php echo $this->createUrl('import'); ?>" aria-expanded="true">Импорт</a></li>
  </ul>
  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->fileFieldRow($model, 'file', ['label' => 'Загрузить файл']); ?>

    </tbody>
  </table>

<?php $this->renderPartial('import/_form_buttons', array('model' => $model, 'fileUploaded' => $fileUploaded)); ?>
<?php $this->endWidget(); ?>