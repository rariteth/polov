<?php
/**
 * @var BOfferController $this
 * @var BOffer $model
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

    <?php if( $model->asa('currencyBehavior') ) {?>
      <?php echo $form->textFieldRow($model, 'price_raw', ['class' => 'span4', 'label' => 'Цена в валюте']); ?>
      <?php echo $form->contentRow($model, 'currencyName',  $model->getCurrencyName()); ?>
    <?php }?>

    <?php if( $model->hasDiscount() ) {?>
      <?php //echo $form->textFieldRow($model, 'price_without_discount'); ?>
      <?php echo $form->contentRow($model, 'price', $model->price, ['label' => 'Цена со скидкой '.$model->discount_percent.'%']); ?>
      <?php echo $form->contentRow($model, 'price_old', $model->price_old); ?>
    <?php } else {?>

      <?php if( $model->asa('currencyBehavior') ) {?>
        <?php echo $form->contentRow($model, 'price', $model->price); ?>
      <?php } else {?>
        <?php echo $form->textFieldRow($model, 'price'); ?>
      <?php }?>
      <?php echo $form->textFieldRow($model, 'price_old'); ?>
    <?php }?>

    <?php echo $form->textFieldRow($model, 'min_order_count'); ?>
    <?php echo $form->textFieldRow($model, 'value_in_pack'); ?>
    <?php //echo $form->dropDownListDefaultRow($model, 'unit', BUnit::listData(), array('class' => 'span2')); ?>
    
    <?php //echo $form->uploadRow($model, 'img', false); ?>

    <?php //echo $form->contentRow($model, 'dump', $model->dump ? 'Да' : 'Нет'); ?>

    <?php echo $form->dropDownListRow($model, 'dump', BProductDump::listData());?>
    <?php echo $form->textFieldRow($model, 'availability_count'); ?>

    <?php //echo $form->textAreaRow($model, 'content'); ?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

    </tbody>
  </table>

<?php
$columns = array();
if( $model->asa('remainderBehavior') )
{
  $remainderList = $model->getRemainderList();
  $warehousesNoEmpty = $remainderList->getWarehouses();
  $warehouseList = $warehousesNoEmpty;
 ?>
  <div class="block-remainders">
    <?php foreach($warehouseList as $key => $warehouse) { ?>
      <div class="item">
        <div class="item__label"><?php echo $warehouse->name;?></div>
        <div class="item__value"><?php echo $model->getRemainder($warehouse->getId());?></div>
      </div>
    <?php }?>
  </div>
  <?php } ?>

<?php $this->widget('backend.modules.product.widgets.ParametersWidget', [
    'model' => $model,
    'form' => $form,
    'hideInPopup' => false
 ]); ?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>