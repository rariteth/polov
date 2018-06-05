<?php
/**
 * @var BOrderDeliveryTypeController $this
 * @var BOrderDeliveryType $model
 * @var BActiveForm $form
*/
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
  <tbody>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'priority', array('class' => 'span1')); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'assignment_id', BProductPartition::listData()); ?>

    <?php echo $form->textFieldRow($model, 'delivery_price'); ?>

    <?php echo $form->textFieldRow($model, 'distance_price'); ?>

    <?php echo $form->textFieldRow($model, 'free_limit'); ?>

    <?php echo $form->checkBoxRow($model, 'always_free_delivery'); ?>

    <?php echo $form->textFieldRow($model, 'min_delivery_period'); ?>

    <?php echo $form->textFieldRow($model, 'max_delivery_period'); ?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct'])?>

    <?php /*echo $form->relatedItemsRow($model, 'items', [
      'priority' => [
        'label' => 'Приоритет',
        'class' => 'span1'
      ],
      'name' => ['class' => 'span2'],
      'assignment_id' => [
        'label' => 'Основной раздел',
        'class' => 'span2',
        'tag' => 'dropdownlist',
        'items' => BProductPartition::listData()
      ],
      'delivery_price' => [
        'label' => 'Цена доставки',
        'class' => 'span1',
      ],
      'free_limit' => [
        'label' => 'Бесплатный порог',
        'class' => 'span2'
      ],
    ]); */?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>