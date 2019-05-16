<?php
/**
 * @var BProductOfferController $this
 * @var BProductOffer $model
 */
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary(array($model)); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'sync_id'); ?>

    <?php echo $form->textFieldRow($model, 'articul'); ?>

    <?php echo $form->textFieldRow($model, 'price'); ?>

    <?php echo $form->textFieldRow($model, 'price_old'); ?>

    <?php //echo $form->uploadRow($model, 'img', false); ?>

    <?php //echo $form->contentRow($model, 'dump', $model->dump ? 'Да' : 'Нет'); ?>

    <?php echo $form->dropDownListRow($model, 'dump', BProductDump::listData());?>

    <?php //echo $form->textAreaRow($model, 'content'); ?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

    </tbody>
  </table>

<?php
$columns = array();
if( $model->asa('remainderBehavior') )
{
  foreach($model->getRemainderManager()->getWarehouses() as $key => $warehouse)
  {
    $columns[] = array('name' => 'remainderList', 'value' => '$data->getRemainder("'.$warehouse->getId().'")', 'header' => $warehouse->getName(), 'filter' => false);
  }
}

$this->widget('BGridView', array(
  'template' => "{items}\n{scripts}",
  'dataProvider' => new CArrayDataProvider(array($model)),
  'columns' => $columns,
));
?>

<?php $this->widget('backend.modules.product.widgets.ParametersWidget', [
    'model' => $model,
    'form' => $form,
    'hideInPopup' => false
 ]); ?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>