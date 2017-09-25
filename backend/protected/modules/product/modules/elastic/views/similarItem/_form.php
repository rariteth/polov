<?php
/**
* @var BSimilarController $this
* @var BSimilarItem $model
* @var string $helperContent
*/
?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>

<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
  <tbody>

  <?php echo $form->dropDownListDefaultRow($model, 'field_type', BSimilarItem::$FIELD_TYPES, ['class' => 'span3 js-field-type',  'v-model' => "fieldType"]); ?>

  <tr class="">
    <td colspan="2"><?php echo isset($helperContent) ? $helperContent : '<div class="js-response"></div>'?></td>
  </tr>

  <?php echo $form->textFieldRow($model, 'parameter', ['class' => 'js-field-parameter']); ?>

  <?php echo $form->textFieldRow($model, 'name', ['class' => 'js-field-name']); ?>

  <?php echo $form->textFieldRow($model, 'boost'); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'data_type', BSimilarItem::$DATA_TYPES, ['class' => 'span3']); ?>

  <?php echo $form->dropDownListDefaultRow($model, 'condition_type', BSimilarItem::$CONDITION_TYPES, ['class' => 'span3']); ?>

  <?php echo $form->checkBoxRow($model, 'visible'); ?>

  </tbody>
</table>

<script language="JavaScript">
  $(function() {
    $('.js-field-type').on('change', function() {
      var url = '<?php echo Yii::app()->createUrl('//product/elastic/bSimilarItem/helper/')?>';

      $.post(url, {'type': $(this).val(), 'parameter' : $('js-field-parameter').val()}, function(result) {
        $('.js-response').replaceWith(result);
      });
    });

    $('body').on('click', '.js-parameter-value', function() {
      $('.js-field-parameter').val($(this).data('attribute'));

      if( $('.js-field-name').val() == '' )
        $('.js-field-name').val($(this).text());
    });
  });
</script>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>

