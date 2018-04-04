<?php
/**
 * @var BController $this
 * @var BTag $model
 * @var BGridView $grid
 */
?>
<div class="pull-right">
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
      'htmlOptions' => array('class' => 'add-tag btn btn-flat'),
      'type' => 'primary',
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
        'class' => 'btn btn-flat',
        'confirm' => 'Вы действительно хотите очистить список привязок?'
      ],
      'type' => 'danger',
      'label' => 'Очистить',
      'url' => $this->createUrl('tag/clearTagItems', ['id' => Yii::app()->request->getParam('id')])
    ]);
    ?>
</div>