<?php
/**
 * @var BPromoCodeController $this
 * @var BPromoCode $model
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

  <table class="detail-view table table-striped table-bordered" id="vue-form">
    <tbody>

    <?php echo $form->textFieldRow($model, 'code'); ?>

    <?php echo $form->textFieldRow($model, 'discount', array('class' => 'span1')); ?>

    <?php //echo $form->textFieldRow($model, 'max_product_discount_price', array('class' => 'span1')); ?>

    <?php echo $form->textFieldRow($model, 'notice'); ?>

    <?php echo $form->checkBoxRow($model, 'for_all_products', ['v-model' =>'forAllProducts']); ?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct', 'trHtmlOptions' => ['v-show' => "!forAllProducts"]])?>

    <?php echo $form->checkBoxRow($model, 'disposable'); ?>

    <?php if( $this->isUpdate() ) echo $form->contentRow($model, 'used', $model->used); ?>

    <?php echo $form->relatedItemsRow($model, 'periods', array(
      'position' => array('class' => 'span1'),
      'date_from' => array('tag' => 'date', 'format' => 'dd.mm.yy 00:00:00'),
      'date_to' => array('tag' => 'date', 'format' => 'dd.mm.yy 23:59:59'),
      'name' => array('class' => 'span3', 'label' => 'Примечание'),
    )) ?>

    <?php echo $form->checkBoxRow($model, 'active'); ?>

    </tbody>
  </table>

  <script language="JavaScript">
    document.addEventListener('DOMContentLoaded', function() {
      new Vue({
        el: '#vue-form',
        data: {
          forAllProducts: $('#argilla_modules_promoCode_models_BPromoCode_for_all_products').prop('checked'),
        }
      })
    });
  </script>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>