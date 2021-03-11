<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductExportController $this
 * @var \argilla\modules\productExportImport\entity\BExport $model
 * @var string|null $urlDownload
 * @var string|null $fileLabel
 */
?>
<?php //Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<h3 class="box-title">Экспорт</h3>

<?php echo $form->errorSummary($model); ?>
<?php $this->renderPartial('common/_tabs', ['active' => 'export']);?>
<table class="detail-view table table-striped table-bordered">
  <tbody>

  <?php $widget = $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct'])?>

  <tr><th><label>Товаров для экспорта:</label></th><td><span id="js-product-count"><?php echo $model->countProductForExport();?></span></td></tr>

  <?php if( isset($urlDownload) ) {?>
    <tr>
      <th><label>Файл:</label></th>
      <td>
        <a class="btn btn-flat btn-primary"
            rel="tooltip"
            data-original-title="Скачать файл"
            href="<?php echo $urlDownload;?>">
          <span class="fa fa-download">&nbsp;<?php echo $fileLabel;?></span>
        </a>
      </td>
    </tr>
  <?php }?>

  </tbody>
</table>

<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      jQuery.fn.yiiGridView.addObserver('<?php echo $widget->grid->id?>', function(gridId, pageHtml) {
        $('#js-product-count').text($(pageHtml).find('#js-product-count').text());
    });
    });
  });

</script>

<?php $this->renderPartial('export/_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>