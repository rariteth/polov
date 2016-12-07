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

  <?php echo $form->textFieldRow($model, 'position_novelty', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'position_sale', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'position_hit', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'position_brand', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'available_amount', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'rating', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'mark_sum', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'voter_amount', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'comment_amount', array('class' => 'span1')); ?>

  <?php echo $form->textFieldRow($model, 'blog_post_id', array('class' => 'span1')); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'name'); ?>

  <?php echo $form->urlRow($model, 'url'); ?>

  <?php echo $form->textFieldRow($model, 'articul'); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'sync_id'); ?>

  <?php echo $form->textFieldRow($model, 'name_site'); ?>

  <?php echo $form->textFieldRow($model, 'name_full'); ?>

  <?php echo $form->textFieldRow($model, 'model'); ?>

  <?php echo $form->textFieldRow($model, 'name_market'); ?>

  <?php echo $form->textFieldRow($model, 'name_1c'); ?>

  <?php echo $form->textFieldRow($model, 'video'); ?>

  <?php echo $form->textFieldRow($model, 'barcode'); ?>

  <?php echo $form->textFieldRow($model, 'unit'); ?>

  <?php //*************************************************** ?>

  <?php //echo $form->dependedInputsChainRow($model, array('partition_id', 'section_id', 'type_id', 'collection_id')); ?>

  <?php echo $form->treeAssignmentsRow($model, ['partition_id', 'section_id', 'type_id', 'collection_id']); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'category_id', BProductCategory::listData()); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'year_id', BProductYear::listData()); ?>

  <?php echo $form->textFieldRow($model, 'price', array('class' => 'span2 auto-change')); ?>

  <?php echo $form->textFieldRow($model, 'price_old', array('class' => 'span2 auto-change')); ?>

  <?php //*************************************************** ?>

  <?php echo $form->textFieldRow($model, 'price_min', array('class' => 'span4')); ?>

  <?php echo $form->textFieldRow($model, 'price_max', array('class' => 'span4')); ?>

  <?php echo $form->textFieldRow($model, 'price_by_card', array('class' => 'span4')); ?>

  <?php //*************************************************** ?>

  <?php echo $form->uploadRow($model, 'product_img', true, array(), array('class' => 'ProductImageGrid'))?>

  <?php echo $form->relatedItemsRow($model, 'videos',  [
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
  ]) ?>

  <?php echo $form->ckeditorRow($model, 'notice');?>

  <?php echo $form->ckeditorRow($model, 'content');?>

  <?php //*************************************************** ?>

  <?php echo $form->ckeditorRow($model, 'geometry', array('class' => 'span1')); ?>

  <?php echo $form->ckeditorRow($model, 'text_fast_view'); ?>

  <?php //*************************************************** ?>

  <?php if( $model->asa('modificationBehavior') ) $this->renderPartial('product.views.product.modification._modification_grid', $_data_)?>

  <?php if( $model->asa('parameterGridBehavior') ) $form->widget('parameterGrid.ParameterGridWidget', array('model' => $model));?>

  <?php $this->widget('offer.OfferWidget', array('model' => $model, 'header' => 'Предложения'))?>

  <?php echo $form->checkBoxRow($model, 'visible');?>

  <?php //*************************************************** ?>

  <?php echo $form->contentRow($model, 'dump', $model->dump ? 'Да' : 'Нет');?>

  <?php if( $this->isUpdate() ) echo $form->contentRow($model, 'gift', $model->gift ? 'Есть' : 'Нет');?>

  <?php //*************************************************** ?>

  <?php echo $form->checkBoxRow($model, 'special_price');?>

  <?php echo $form->checkBoxRow($model, 'sale');?>

  <?php echo $form->checkBoxRow($model, 'hit');?>

  <?php echo $form->checkBoxRow($model, 'action');?>

  <?php echo $form->checkBoxRow($model, 'novelty');?>

  <?php //*************************************************** ?>

  <?php echo $form->checkBoxRow($model, 'status_call');?>

  <?php echo $form->checkBoxRow($model, 'better_price');?>

  <?php echo $form->checkBoxRow($model, 'rent');?>

  <?php echo $form->checkBoxRow($model, 'found_cheaper');?>

  <?php //*************************************************** ?>

  <?php //echo $form->checkBoxRow($model, 'main');?>

  <?php //echo $form->checkBoxRow($model, 'popular');?>

  <?php //echo $form->checkBoxRow($model, 'spec');?>

  <?php //echo $form->checkBoxRow($model, 'discount');?>

  <?php //echo $form->checkBoxRow($model, 'xml');?>

  <?php //*************************************************** ?>

  <?php $this->renderPartial('_tags', array('model' => $model, 'form' => $form)); ?>

  </tbody>
</table>

<?php $this->widget('ParametersWidget', array('model' => $model, 'form' => $form, 'hideParametersContent' => [86]));?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>