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

    <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'price'); ?>

    <?php echo $form->textFieldRow($model, 'distance_price'); ?>

    <?php echo $form->textFieldRow($model, 'free_delivery_price_limit'); ?>

    <?php echo $form->ckeditorRow($model, 'notice'); ?>

    <?php echo $form->ckeditorRow($model, 'short_text'); ?>

    <?php echo $form->relatedItemsRow($model, 'items', [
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
    ]); ?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>