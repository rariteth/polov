<?php
/**
 * @var BOrderDeliveryTypeController $this
 * @var BOrderDeliveryType $model
 * @var BActiveForm $form
*/

use argilla\ext\retailCrm\components\Dictionaries;
use argilla\ext\retailCrm\components\RetailCrmHelper;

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

    <?php //echo RetailCrmHelper::getInstance()->fromElement($form, $model, Dictionaries::getInstance()->getDeliveryListByTemplate()); ?>

    <?php echo $form->checkBoxRow($model, 'price_dependent_sum', [' v-model'=> "showDependentChecked"]); ?>

    <?php if( $this->isUpdate() ) { ?>
      <tr v-show="showDependentChecked">
        <?php
               echo $this->widget(RelatedItemsWidget::class, [
                 'model' => $model,
                 'label' => 'Стоимоть в зависимости от сумму',
                 'relation' => 'price_dependent_sum_data',
                 'className' => \argilla\core\json\JsonField::class,
                 'attributes' => [
                   'from' => ['class' => 'span1', 'label' => 'От'],
                   'to' => ['class' => 'span1', 'label' => 'До'],
                   'price' => ['class' => 'span1', 'label' => 'Стоимость'],
                 ]
              ], true)
        ?>
      </tr>
      <?php }?>

    <?php echo $form->textFieldRow($model, 'price', ['trHtmlOptions' => ['v-show' => "!showDependentChecked"]]); ?>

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

<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {

    formvm = new Vue({
      el: '#<?php echo $model->getFormId()?>',
      data: {
        showDependentChecked: $('#BOrderDeliveryType_price_dependent_sum').prop('checked')
      },
    });
  });

</script>
