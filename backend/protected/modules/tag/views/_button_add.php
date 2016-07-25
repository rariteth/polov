<?php
/**
 * @var BController $this
 * @var BProduct $model
 * @var BGridView $grid
 */
?>
<div class="s-buttons s-buttons-top">
  <?php
  $assignerOptions = array(
    'iframeUrl' => $this->createUrl("/product/product", array('popup' => true, 'BPkColumn[associationClass]' => 'BEmptyProductAssociation')),
    'submitUrl' => $this->createUrl("/tag/tag/assignmentTag/", array('id' => Yii::app()->request->getQuery('id'))),
    'updateGridId' => $grid->id,
    'addButton' => true,
    'multiSelect' => true,
    'ajaxSubmitOnChange' => false
  );

  $button = $this->widget('BButton', array(
    'htmlOptions' => array('class' => 'add-tag btn btn-info'),
    'label' => 'Добавить',
    'popupDepended' => true,
  ));

  $selectSelector = 'add-tag';

  Yii::app()->clientScript->registerScript('AssignerButtonScript'.$selectSelector, "
      jQuery(document).on('click', '.{$selectSelector}', function(e){
        e.preventDefault();
        assigner.apply(this, ".CJavaScript::encode($assignerOptions).");
      });
    ");
  ?>
</div>