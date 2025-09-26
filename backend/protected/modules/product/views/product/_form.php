<?php
/**
 * @var BProductController $this
 * @var array $_data_
 * @var BProduct $model
 * @var BProductAssignment $assignmentModel
 */
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary(array($model) + $assignmentModel); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
  <tbody>

  <?php $this->renderPartial('_copier', CMap::mergeArray($_data_, array('form' => $form))); ?>

  <?php if( !$model->isNewRecord ) echo $form->contentRow($model, 'last_modified', date('Y.m.d H:i:s', strtotime($model->last_modified))); ?>

  <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

  <?php //*************************************************** ?>

  <?php //echo $form->textFieldRow($model, 'model'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php //echo $form->textFieldRow($model, 'alt_name'); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->textFieldRow($model, 'articul'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'sync_id'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->treeAssignmentsRow($model, ['partition_id', 'section_id']); ?>

  <?php //echo $form->treeAssignmentsRow($model, ['section_id']); ?>

  <?php echo $form->dependedInputsChainRow($model, ['category_id', 'collection_id']); ?>

  <?php echo $form->dropDownListRow($model, 'cities', BContact::model()->listData('id', 'name', new CDbCriteria(array
  ('condition' => 'visible = 1'))), ['multiple' => 'true', 'empty' => 'Не выбрано']); ?>

  <?php //echo $form->dropDownListDefaultRow($model, 'category_id', BProductCategory::listData()); ?>

  <?php echo $form->dropDownListRow($model, 'currency_id', BProductCurrency::listData()); ?>

  <?php if( $model->offers ) {?>
      <?php if( $model->hasDiscount() ) {?>
        <?php echo $form->contentRow($model, 'price', $model->price, ['label' => 'Цена со скидкой '.$model->discount_percent.'%']); ?>
        <?php echo $form->contentRow($model, 'price_old', $model->price_old); ?>
    <?php } else {?>
        <?php echo $form->contentRow($model, 'price', $model->price, array('class' => 'span2 auto-change')); ?>
        <?php echo $form->contentRow($model, 'price_old', $model->price_old, array('class' => 'span2 auto-change')); ?>
    <?php }?>
  <?php } else {?>
    <?php echo $form->textFieldRow($model, 'price', array('class' => 'span2 auto-change')); ?>
    <?php echo $form->textFieldRow($model, 'price_old', array('class' => 'span2 auto-change')); ?>
  <?php }?>

  <?php $unitList = BUnit::listData()?>
  
  <?php echo $form->textFieldRow($model, 'min_order_count'); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'unit', $unitList, array('class' => 'span2')); ?>

  <?php echo $form->textFieldRow($model, 'value_in_pack', array('class' => 'span2')); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'unit_in_pack', $unitList, array('class' => 'span2')); ?>

  <?php echo $form->textFieldRow($model, 'expense_on_unit'); ?>

  <?php echo $form->textFieldRow($model, 'delivery_time'); ?>

  <?php echo $form->textFieldRow($model, 'xml_sales_notes'); ?>
  
  <?php echo $form->textFieldRow($model, 'weight'); ?>
  
  <?php echo $form->textFieldRow($model, 'dimensions'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->uploadRow($model, 'product_img', true, array(), array('class' => 'ProductImageGrid'))?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'content');?>

  <?php //*************************************************** ?>

  <?php if( $model->asa('modificationBehavior') ) $this->renderPartial('product.views.product.modification._modification_grid', $_data_)?>

  <?php if( $model->asa('parameterGridBehavior') ) $form->widget('parameterGrid.ParameterGridWidget', array('model' => $model));?>

  <?php $this->widget('offer.OfferWidget', array('model' => $model, 'header' => 'Торговые предложения'))?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

  <?php //*************************************************** ?>

  <?php //echo $form->contentRow($model, 'dump', $model->dump ? 'Да' : 'Нет');?>
  <?php //echo $form->dropDownListRow($model, 'dump', BProductDump::listData());?>

  <?php if( !$model->isNewRecord &&  $model->asa('offerBehavior') && $model->offers )
          echo $form->contentRow($model, 'dump', Arr::get(BProductDump::listData(), $model->dump));
        else
          echo $form->dropDownListRow($model, 'dump', BProductDump::listData());
  ?>

  <?php //*************************************************** ?>

  <?php echo $form->checkBoxRow($model, 'main');?>

  <?php echo $form->checkBoxRow($model, 'novelty');?>

  <?php echo $form->checkBoxRow($model, 'spec');?>

  <?php echo $form->checkBoxRow($model, 'recommendable');?>

  <?php //*************************************************** ?>

  <?php //echo $form->checkBoxRow($model, 'action');?>

  <?php //echo $form->checkBoxRow($model, 'discount');?>

  <?php //echo $form->checkBoxRow($model, 'free_delivery');?>

  <?php echo $form->checkBoxRow($model, 'xml');?>
  <?php echo $form->checkBoxRow($model, 'xml_advert');?>
  <?php echo $form->checkBoxRow($model, 'xml_google');?>

  <?php //*************************************************** ?>

  <?php //$this->renderPartial('_tags', array('model' => $model, 'form' => $form)); ?>

  </tbody>
</table>

<?php
/*$columns = array();
foreach($model->getRemainderManager()->getWarehouses() as $key => $warehouse)
{
  $columns[] = array('name' => 'remainderList', 'value' => '$data->getRemainder("'.$warehouse->getId().'")', 'header' => $warehouse->name, 'filter' => false);
}

$this->widget('BGridView', array(
  'template' => "{items}\n{scripts}",
  'dataProvider' => new CArrayDataProvider(array($model)),
  'columns' => $columns,
));*/
?>

<?php $this->widget('backend.modules.product.widgets.ParametersWidget', array('model' => $model, 'form' => $form));?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>
