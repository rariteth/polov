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

    <?php
    if( env('RETAILCRM_ENABLED') )
    {
      $list = \argilla\ext\retailCrm\components\Dictionaries::getInstance()->getDeliveryListByTemplate();
      if( !empty($model->retailcrm_code) && !isset($list[$model->retailcrm_code]) )
      {
        $list = array_merge([$model->retailcrm_code => "[{$model->retailcrm_code}] НЕВЕРНЫЙ КОД"], $list);
      }
      echo $form->dropDownListDefaultRow($model, 'retailcrm_code', $list);
    }?>

    <?php echo $form->textFieldRow($model, 'price'); ?>

    <?php echo $form->textFieldRow($model, 'distance_price'); ?>

    <?php echo $form->textFieldRow($model, 'free_delivery_price_limit'); ?>

    <?php echo $form->textFieldRow($model, 'min_delivery_period'); ?>

    <?php echo $form->textFieldRow($model, 'max_delivery_period'); ?>

    <?php echo $form->ckeditorRow($model, 'notice'); ?>

    <?php echo $form->ckeditorRow($model, 'short_text'); ?>

    <?php $form->widget('DeliveryTypeItemsWidget', ['model' => $model])?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>