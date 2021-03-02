<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductExportImport $this
 * @var \argilla\modules\productExportImport\entity\BExport $model
 */
?>
<?php //Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<h3 class="box-title">Импорт</h3>

<?php echo $form->errorSummary($model); ?>
  <ul class="nav nav-tabs">
    <li class=""><a href="<?php echo $this->createUrl('export');?>" aria-expanded="false">Экспорт</a></li>
    <li class="active"><a href="<?php echo $this->createUrl('import');?>"  aria-expanded="true">Импорт</a></li>
  </ul>
  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php //$widget = $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct'])?>

    <tr><th><label>Товаров для экспорта:</label></th><td><span id="js-product-count"><?php echo 1234?></span></td></tr>


    </tbody>
  </table>

  <script language="JavaScript">
    document.addEventListener('DOMContentLoaded', function() {
      $(function() {
        jQuery.fn.yiiGridView.addObserver('<?php //echo $widget->grid->id?>', function(gridId, pageHtml) {
          $('#js-product-count').text($(pageHtml).find('#js-product-count').text());
        });
      });
    });

  </script>

<?php //$this->renderPartial('export/_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>