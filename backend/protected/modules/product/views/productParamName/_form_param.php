<?php
/* @var BProductParamNameController $this */
/* @var BProductParamName $model */
/* @var BActiveForm $form */
?>

<?php echo $form->dropDownListRow($model, 'parent', CHtml::listData(BProductParamName::model()->groups()->findAll(), 'id', 'name')); ?>

<?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

<?php echo $form->textFieldRow($model, 'selection_position', array('class' => 'span1')); ?>

<?php echo $form->textFieldRow($model, 'name'); ?>

<?php if( !$model->isNewRecord /*&& $model->selection*/ ) echo $form->urlRow($model, 'paramAlias', ['label' => 'Алиас фильтра']); ?>

<?php if( $model->isNewRecord ) {?>
  <?php echo $form->dropDownListRow($model, 'type', $model->types); ?>
<?php } else {?>
  <tr class="">
    <th class=""><label for="">Тип параметра *</label></th>
    <td><?php echo $form->dropDownList($model, 'type', $model->types, ['class' => 'form-control', 'id' => 'param_type', 'data-current-type' => $model->type, 'data-id' => $model->id]); ?></td>
  </tr>
  <script language="JavaScript">
    document.addEventListener('DOMContentLoaded', function() {
      $(function() {
        $('#param_type').on('change', function() {
          if( $(this).val() == $(this).data('current-type') )
            return;

          if( !confirm('Смена типа параметра может привести к частичной потере данных, вы уверены что хотите изменить тип данных?')) {
            $(this).val($(this).data('current-type'));
            return;
          }

          self = this;
          $.post('/backend/product/productParamName/changeParamType', {'id': $(this).data('id'), 'type' : $(this).val()}, function(response) {
            if( response.status == 'success' )
              location.reload();
            else {
              $(self).val($(self).data('current-type'));
              alert(response.message)
            }
          }, 'json');
        })
      });
    });
  </script>

<?php }?>

<?php echo $form->autocompleteRow($model, 'subgroup'); ?>

<?php echo $form->ckeditorRow($model, 'notice'); ?>

<?php if( !in_array($model->type, array('text', 'slider')) ) { ?>
  <?php echo $form->relatedItemsRow($model, 'variants', $model->getRelatedItems() ) ?>
<?php } ?>

<?php echo $form->textFieldRow($model, 'key', array('class' => 'span4'));?>

<?php if( Yii::app()->getModule('product')->getModule('offer')->enabled  ) {?>
  <?php echo $form->checkBoxRow($model, 'use_in_offer');?>
<?php }?>

<?php //echo $form->checkBoxRow($model, 'show_popular');?>

<?php echo $form->checkBoxRow($model, 'visible');?>

<?php echo $form->checkBoxRow($model, 'product');?>

<?php echo $form->checkBoxRow($model, 'section');?>

<?php echo $form->checkBoxRow($model, 'section_list');?>

<?php //echo $form->checkBoxRow($model, 'selection');?>

<?php echo $form->checkBoxRow($model, 'system');?>

<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      $('#BProductParamName_type').on('change', function() {
        $.post('', $(this).val(), function($data) {
          dialog()
        });
      });
    });
  });
</script>
