<?php
/* @var BProductFilterController $this */
/* @var BFacetParameter $model */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->dropDownListDefaultRow($model, 'parent', BFacetParameter::listData('id', function($data){ return $data->name.' ('.$data->parameter.')';}), ['class' => 'span3']); ?>

    <?php echo $form->textFieldRow($model, 'position', ['class' => 'span2']); ?>

    <?php $this->widget('backend.modules.product.components.filterAttributesHelper.FilterAttributesWidget', ['form' => $form, 'model' => $model])?>

    <?php echo $form->dropDownListDefaultRow($model, 'data_type', BFacetParameter::$DATA_TYPES, ['class' => 'span3']); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'filter_type', BFacetParameter::$FILTER_TYPES, ['class' => 'span3']); ?>

    <?php echo $form->checkBoxRow($model, 'multiselect');?>

    <?php echo $form->textFieldRow($model, 'alias', ['class' => 'span2']); ?>

    <?php if( $model->filter_type == BFacetParameter::SLIDER ) echo $form->textFieldRow($model, 'slider_step', ['class' => 'span1']);?>

    <?php if( $model->filter_type == BFacetParameter::SLIDER ) echo $form->textFieldRow($model, 'slider_border_range', ['class' => 'span1']);?>

    <?php echo $form->dropDownListRow($model, 'sorting_type', BFacetParameter::$SORTING_TYPES, ['class' => 'span3']); ?>

    <?php if( $model->filter_type !== BFacetParameter::RANGE ) echo $form->checkBoxRow($model, 'use_custom_items');?>

    <?php if( $model->filter_type !== BFacetParameter::RANGE && $model->use_custom_items ) {?>
      <?php echo $this->widget('RelatedItemsWidget', [
        'model' => $model,
        'relation' => 'data',
        'className' => 'FilterData',
        'attributes' => [
          'id' => ['class' => 'span1'],
          'name' => ['class' => 'span1'],
        ]
      ], true);?>
    <?php }?>

    <?php if( $model->filter_type === BFacetParameter::RANGE ) {?>
      <?php echo $this->widget('RelatedItemsWidget', [
        'model' => $model,
        'relation' => 'data',
        'className' => 'FilterData',
        'attributes' => [
          'from' => ['class' => 'span1'],
          'to' => ['class' => 'span1'],
        ]
      ], true);?>
    <?php }?>

    <?php echo $form->textFieldRow($model, 'default_value', ['class' => 'span2']); ?>

    <?php echo $form->textAreaRow($model, 'notice'); ?>

    <?php echo $form->textAreaRow($model, 'eval_code', ['class' => 'span2', 'hint' => 'Пример: return $value > 10 ? 0 : 1; или return $product[\'dump\'] == 0 ? 0 : 1;']); ?>

    <?php echo $form->checkBoxRow($model, 'empty_missing', ['class' => 'span2']); ?>

    <?php echo $form->checkBoxRow($model, 'show_one');?>

    <?php //echo $form->checkBoxRow($model, 'hidden');?>

    <?php //echo $form->checkBoxRow($model, 'show_popular');?>

    <?php echo $form->checkBoxRow($model, 'visible');?>

    <?php echo $form->checkBoxRow($model, 'collapsed');?>

    <?php echo $form->checkBoxListRow($model, 'groups_json', BFacetGroup::listData('group', 'name'));?>

    <?php /* echo $this->widget('RelatedItemsWidget', [
      'model' => $model,
      'relation' => 'data',
      'className' => 'FilterData',
      'attributes' => [
        'id' => ['class' => 'span1'],
        'name' => ['class' => 'span1'],
      ]
    ], true);/ ?>

    <?php /*$form->widget('backend.modules.product.widgets.FilterVariantWidget', [
      'templateButtonColumn' => '',
      'modelName' => 'BFacetVariant',
      'modelAttribute' => 'parameter',
      'modelId' => $model->parameter,
      'urlRoute' => 'BSimilarItem',
      'urlCreate' => $this->createUrl('//product/elastic/similarItem/create', ['BFacetVariant' => Yii::app()->request->getQuery('BFacetVariant', ['parent' => $model->id]), 'popup' => true]),
    ]);*/?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>