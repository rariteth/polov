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

  <?php echo $form->textFieldRow($model, 'rating', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'amount_marks', array('class' => 'span1')); ?>

  <?php //echo $form->textFieldRow($model, 'model'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->textFieldRow($model, 'alt_name'); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->textFieldRow($model, 'articul'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'sync_id'); ?>

  <?php //echo $form->textFieldRow($model, 'unit'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->dependedInputsChainRow($model, ['section_id', 'type_id']); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'category_id', BProductCategory::listData()); ?>

  <?php echo $form->dependedInputsChainRow($model, ['country_id', 'region_id', 'district_id']); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'year_id', BProductYear::listData()); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'volume_id', BProductVolume::listData()); ?>

  <?php echo $form->textFieldRow($model, 'bottles_box', ['class' => 'span1']) ?>

  <?php if( $this->isUpdate() ) {?>

    <?php  echo $this->widget('RelatedItemsWidget', [
      'model' => $model,
      'relation' => 'set_discount_matrix',
      'className' => 'FilterData',
      'label' => 'Матрица скидок',
      'attributes' => [
        'from' => ['class' => 'span1'],
        'to' => ['class' => 'span1'],
        'discount' => ['class' => 'span1'],
      ]
    ], true);?>

    <?php $this->widget('AssociationWidget', array('model' => $model));?>

    <?php echo $form->associationButtonRow($model, 'Состав сета', 'BProduct', 'index')?>

  <?php }?>

  <?php echo $form->textFieldRow($model, 'price', array('class' => 'span2 auto-change')); ?>

  <?php echo $form->textFieldRow($model, 'price_old', array('class' => 'span2 auto-change')); ?>

  <?php if( !$model->set ) echo $form->textFieldRow($model, 'score_percent', array('class' => 'span2')); ?>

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

  <?php echo $form->textFieldRow($model, 'video'); ?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->checkBoxRow($model, 'index_notice'); ?>

  <?php echo $form->ckeditorRow($model, 'content');?>

  <?php //*************************************************** ?>

  <?php if( $model->asa('modificationBehavior') ) $this->renderPartial('product.views.product.modification._modification_grid', $_data_)?>

  <?php if( $model->asa('parameterGridBehavior') ) $form->widget('parameterGrid.ParameterGridWidget', array('model' => $model));?>

  <?php //$this->widget('offer.OfferWidget', array('model' => $model, 'header' => 'Предложения'))?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

  <?php //*************************************************** ?>

  <?php //echo $form->contentRow($model, 'dump', $model->dump ? 'Да' : 'Нет');?>

  <?php echo $form->dropDownListRow($model, 'dump', BProductDump::listData());?>

  <?php echo $form->checkBoxRow($model, 'available_for_order');?>

  <?php //*************************************************** ?>

  <?php echo $form->checkBoxRow($model, 'main');?>

  <?php echo $form->checkBoxRow($model, 'novelty');?>

  <?php echo $form->checkBoxRow($model, 'discount');?>

  <?php // echo $form->checkBoxRow($model, 'spec');?>

  <?php echo $form->checkBoxRow($model, 'recommendable');?>

  <?php echo $form->checkBoxRow($model, 'quick_delivery');?>

  <?php echo $form->checkBoxRow($model, 'set');?>

  <?php //*************************************************** ?>

  <?php //echo $form->checkBoxRow($model, 'hit');?>

  <?php //echo $form->checkBoxRow($model, 'action');?>

  <?php //echo $form->checkBoxRow($model, 'sale');?>

  <?php //echo $form->checkBoxRow($model, 'popular');?>

  <?php //echo $form->checkBoxRow($model, 'xml');?>

  <?php //*************************************************** ?>

  <?php //$this->renderPartial('_tags', array('model' => $model, 'form' => $form)); ?>

  </tbody>
</table>

<?php $this->widget('ParametersWidget', array('model' => $model, 'form' => $form));?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>