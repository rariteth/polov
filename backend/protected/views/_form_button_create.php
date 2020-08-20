<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>

<div class="pull-right">
  <?php $urlParams = isset($model) ? [get_class($model) => Yii::app()->request->getQuery(get_class($model), array())] : [];?>
  <?php $url = $this->createUrl('create', $urlParams);?>
  <?php $this->widget('BButton', array(
    'label' => 'Добавить',
    'url' => $url,
    'popupDepended' => true,
  )); ?>
</div>