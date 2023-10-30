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
      
  <tr><td></td></tr>
  
  <?php 
    $widget2 = $this->widget('backend.modules.filter.components.BFilterFieldsGridWidget', ['model' => $modelF, 'destination' => 'BProduct'])?>
  <tr><td></td></tr>
  <tr><th><label>Другие настройки выгрузки:</label></th>
      <td>
        <div class="checkbox-list filter-container">
            <div class="col checkbox"><label><input id="only_products" value="1" type="checkbox">Продукты без предложений</label></div>
            <div class="col checkbox"><label><input id="only_sections" value="1" type="checkbox">Только продукты с ID разделов</label></div>
            <div class="col checkbox"><label><input id="gsheet" value="1" type="checkbox">Выгрузить в Google документ</label></div>
          </div>      
      </td>
  </tr>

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
        
        const btn=$('a.btn').filter(function(){ return $(this).text() == 'Выгрузить';})
        
        $('input#only_sections,input#only_products,input#gsheet').on('change load',function(){
            
            let url = new URL(btn.prop('href'));
            
            let params = new URLSearchParams(url.search);
            
            if($(this).attr('id')=='only_sections') if($(this).is(':checked')) params.append("only_sections",1); else params.delete("only_sections");
            
            if($(this).attr('id')=='only_products') if($(this).is(':checked')) params.append("only_products",1); else params.delete("only_products");
            
            if($(this).attr('id')=='gsheet') if($(this).is(':checked')) params.append("gsheet",1); else params.delete("gsheet");

            btn.prop('href','<?php echo $this->createUrl('exportRun');?>?'+params.toString());
        }).trigger('load');
        
    });
  });

</script>



<?php $this->renderPartial('export/_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>