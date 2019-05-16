<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>

<div class="pull-right">
  <?php /*$this->widget('BButton', array(
    'label' => 'Экспортировать',
    'url' => $this->createUrl('//command/command/export', ['BCommand[parameters][criteria]' => Yii::app()->request->getQuery(get_class($model), array())]),
    'htmlOptions' => ['target' => '_blank'],
    'popupDepended' => true,
  )); */?>
  <?php /*$this->widget('BButton', array(
    'label' => 'Действия',
    'url' => $this->createUrl('operations', [get_class($model) => Yii::app()->request->getQuery(get_class($model), [])]),
    'popupDepended' => true,
  )); */?>

  <?php $this->widget('BButton', array(
    'label' => 'Добавить',
    'url' => $this->createUrl('create', [get_class($model) => Yii::app()->request->getQuery(get_class($model), [])]),
    'popupDepended' => true,
  )); ?>

</div>