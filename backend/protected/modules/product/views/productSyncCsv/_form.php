<?php
/**
* @var BProductSyncCsvController $this
* @var BProductSyncCsv $model
*/
?>
<?php Yii::app()->breadcrumbs->show(); ?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
  <tbody>

  <?php
    if( !$this->isUpdate() )
      echo $form->textFieldRow($model, 'name', array('value' => date("Обновление каталога d.m.Y H:i:s")));
    else
      echo $form->textFieldRow($model, 'name');
  ?>

  <?php echo $form->uploadRow($model, 'file', false); ?>

  <?php echo $form->textRow($model, 'statusName'); ?>

  <?php if( $model->isReady() ) {?>
    <tr id="import-button-block">
      <th></th>
      <td>
        <?php $this->widget('BButton', array(
          'htmlOptions' => array('id' => 'import-button'),
          'buttonType' => 'ajaxButton',
          'ajaxOptions' => array(
            'timeout' => 50,
            'beforeSend' => new CJavaScriptExpression("function( xhr ){ $('#import-button-block').hide()}"),
            'complete ' => new CJavaScriptExpression("function(){location.reload();}"),
            'error' => new CJavaScriptExpression("function( event, request, settings  ){ location.reload(); }"),
          ),
          'label' => 'Обновить',
          'url' => $this->createUrl('productSyncCsv/import', array('id' => $model->id)),
          'type' => 'info',
        ));?>
      </td>
    </tr>
  <?php }?>

  <?php /* if( $model->isCompleted()) {?>
    <tr id="import-button-block">
      <th>Состояние</th>
      <td>
        <?php echo $model->status_comment ?></br>
        Записей: <?php echo $model->total_items ?></br>
        Обработка записи: <?php echo $model->process_item ?></br>
        Использовано памяти: <?php echo $model->used_memory ?></br>
        Время последнего обновления: <?php echo date("d.m.Y H:i:s", strtotime($model->last_update_time))?></br>
      </td>
    </tr>
  <?php } ?>

  <?php if( $this->isUpdate() ) $this->renderPartial('_messages', $_data_) */?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>

