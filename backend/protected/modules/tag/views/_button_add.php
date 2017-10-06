<?php
/**
 * @var BController $this
 * @var BTag $model
 * @var BGridView $grid
 */
?>
<div class="s-buttons s-buttons-top">
  <?php
    $assignerOptions = array(
      'iframeUrl' => $this->createUrl("/product/product", array('popup' => true, 'BPkColumn[associationClass]' => 'tag.components.BTagAssociation', 'src' => 'product','srcId' => Yii::app()->request->getQuery('id'))),
      'submitUrl' => $this->createUrl("/tag/tag/assignmentTag/", array('id' => Yii::app()->request->getQuery('id'))),
      'updateGridId' => $grid->id,
      'addButton' => true,
      'multiSelect' => true,
      'ajaxSubmitOnChange' => false
    );

    $button = $this->widget('BButton', array(
      'htmlOptions' => array('class' => 'add-tag btn'),
      'type' => BButton::TYPE_INFO,
      'label' => 'Добавить',
    ));
    $selectSelector = 'add-tag';
    Yii::app()->clientScript->registerScript('AssignerButtonScript'.$selectSelector, "
        jQuery(document).on('click', '.{$selectSelector}', function(e){
          e.preventDefault();
          assigner.apply(this, ".CJavaScript::encode($assignerOptions).");
        });
      ");
  ?>

  <?php
    $this->widget('BButton', [
      'htmlOptions' => [
        'class' => 'btn',
        'confirm' => 'Вы действительно хотите очистить список привязок?'
      ],
      'type' => BButton::TYPE_CLEAR,
      'label' => 'Очистить',
      'url' => $this->createUrl('tag/clearTagItems', ['id' => Yii::app()->request->getParam('id')])
    ]);
    ?>
</div>