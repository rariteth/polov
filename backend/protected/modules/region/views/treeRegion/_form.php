<?php
/**
 * @var TreeRegionController $this
 * @var TreeData $modelDataTree
 * @var string $path
 */
?>
<?php Yii::app()->breadcrumbs->show();?>

<?php
/**
 * @var $form BActiveForm
 */
$form = $this->beginWidget('BActiveForm', array('id' => $modelDataTree->getFormId())); ?>

<?php if( !empty($modelDataTree->id) ) $this->renderPartial('_form_buttons');?>
<?php //echo $form->errorSummary(); ?>

<table id="yw0" class="detail-view table table-striped table-bordered">
  <thead>
    <th colspan="2">Данные</th>
  </thead>

  <tbody>
    <tr>
      <td colspan="2"><?php echo $path?> &nbsp;</td>
    </tr>
    <?php echo $form->checkBoxRow($modelDataTree, 'show_default') ?>
  </tbody>
</table>

<?php if( !empty($modelDataTree->id) ) $this->renderPartial('_form_buttons');?>
<?php $this->endWidget(); ?>