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

  <?php echo $form->dropDownListDefaultRow($model, 'partition_id', BProductPartition::listData()); ?>

  <?php echo $form->dependedInputsChainRow($model, ['country_id', 'category_id', 'collection_id']); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'currency_id', BProductCurrency::listData(), array('class' => 'span2')); ?>

  <?php echo $form->textFieldRow($model, 'price_raw', array('class' => 'span2 auto-change')); ?>

  <?php echo $form->textFieldRow($model, 'price', array('class' => 'span2 auto-change')); ?>

  <?php echo $form->textFieldRow($model, 'price_old', array('class' => 'span2 auto-change')); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'unit', BUnit::listData(), array('class' => 'span2')); ?>

  <?php echo $form->textFieldRow($model, 'width', array('class' => 'span2')); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'width_unit', BProductSizeDictionary::listData(), array('class' => 'span2')); ?>

  <?php echo $form->textFieldRow($model, 'length', array('class' => 'span2')); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'length_unit', BProductSizeDictionary::listData(), array('class' => 'span2')); ?>

  <?php echo $form->textFieldRow($model, 'rapport', array('class' => 'span2')); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'rapport_unit', BProductSizeDictionary::listData(), array('class' => 'span2')); ?>

  <?php //*************************************************** ?>

  <?php echo $form->uploadRow($model, 'product_img', true, array(), array('class' => 'ProductImageGrid'))?>

  <?php /*echo $form->relatedItemsRow($model, 'videos',  [
    'position' => ['class' => 'span1'],
    'type' => [
      'tag' => 'dropdownlist',
      'items' => BProductVideo::listTypes(),
      'class' => 'span2',
      'defaultItem' => ['large' => 'Большое'],
    ],
    'name' => [
      'class' => 'span2'
    ],
    'video',
  ])*/ ?>

  <?php //echo $form->textFieldRow($model, 'video'); ?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'content');?>

  <?php //*************************************************** ?>

  <?php if( $model->asa('modificationBehavior') ) $this->renderPartial('product.views.product.modification._modification_grid', $_data_)?>

  <?php if( $model->asa('parameterGridBehavior') ) $form->widget('parameterGrid.ParameterGridWidget', array('model' => $model));?>

  <?php //$this->widget('offer.OfferWidget', array('model' => $model, 'header' => 'Предложения'))?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

  <?php //*************************************************** ?>

  <?php //echo $form->contentRow($model, 'dump', $model->dump ? 'Да' : 'Нет');?>

  <?php echo $form->dropDownListRow($model, 'dump', BProductDump::listData());?>

  <?php //*************************************************** ?>

  <?php echo $form->checkBoxRow($model, 'main');?>

  <?php echo $form->checkBoxRow($model, 'action');?>

  <?php echo $form->checkBoxRow($model, 'novelty');?>

  <?php echo $form->checkBoxRow($model, 'spec');?>

  <?php //*************************************************** ?>

  <?php // echo $form->checkBoxRow($model, 'discount');?>

  <?php // echo $form->checkBoxRow($model, 'quick_delivery');?>

  <?php // echo $form->checkBoxRow($model, 'free_delivery');?>

  <?php //echo $form->checkBoxRow($model, 'xml');?>

  <?php //*************************************************** ?>

  <?php //$this->renderPartial('_tags', array('model' => $model, 'form' => $form)); ?>

  </tbody>
</table>

<?php
/*$columns = array();
foreach($model->getRemainderManager()->getWarehouses() as $key => $warehouse)
{
  $columns[] = array('name' => 'remainderList', 'value' => '$data->getRemainder("'.$warehouse->getId().'")', 'header' => $warehouse->getName(), 'filter' => false);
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