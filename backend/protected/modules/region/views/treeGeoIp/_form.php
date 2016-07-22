<?php
/* @var $this TreeRegionController */
/* @var $model Tree */
/* @var $modelData TreeData
/* @var $path string */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/**
 * @var $form BActiveForm
 */
$form = $this->beginWidget('BActiveForm', array('id' => $modelData->getFormId())); ?>

<?php if( !empty($model->id) ) $this->renderPartial('_form_buttons');?>
<?php echo $form->errorSummary($modelData); ?>

<table id="yw0" class="detail-view table table-striped table-bordered">
<thead>
  <th colspan="2">Данные</th>
</thead>
<tbody>

  <tr>
    <td colspan="2"><?php echo $path?> &nbsp;</td>
  </tr>

  <?php if( !empty($model->id) ) { ?>
    <?php echo $form->checkBoxRow($modelData, 'visible') ?>
  <?php } ?>

</tbody>
</table>

<?php if( !empty($model->id) ) $this->renderPartial('_form_buttons');?>
<?php $this->endWidget(); ?>