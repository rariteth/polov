<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>

<div class="pull-right">
  <?php $this->widget('BButton', array(
    'label' => 'Добавить',
    'url' => $this->createUrl('create', [get_class($model) => Yii::app()->request->getQuery(get_class($model), array())]),
    'popupDepended' => true,
  )); ?>
</div>