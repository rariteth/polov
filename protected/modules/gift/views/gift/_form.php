<?php
/**
 * @var \argilla\modules\gift\controllers\BGiftController $this
 * @var \argilla\modules\gift\models\BGiftGroup $model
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

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textAreaRow($model, 'description'); ?>

    <?php echo $form->urlRow($model, 'url'); ?>

    <?php echo $form->textFieldRow($model, 'min_order_sum', array('class' => 'span1')); ?>

    <?php echo $form->checkBoxRow($model, 'for_all_products', ['v-model' =>'forAllProducts']); ?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', ['model' => $model, 'destination' => 'BProduct', 'trHtmlOptions' => ['v-show' => "!forAllProducts"]])?>

    <?php echo $form->checkBoxRow($model, 'market_xml'); ?>

    <?php echo $form->checkBoxRow($model, 'visible'); ?>

    </tbody>
  </table>

  <script language="JavaScript">
    document.addEventListener('DOMContentLoaded', function() {
      new Vue({
        el: '#vue-form',
        data: {
          forAllProducts: $('#argilla_modules_gift_models_BGiftGroup_for_all_products').prop('checked'),
        }
      })
    });
  </script>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>