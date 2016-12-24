<?php
/**
 * @var $this BController
 * @var $model BAction
 * @var $dataProvider BActiveDataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php $this->widget('BGridView', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    array('name' => 'period', 'filter' => false),
    array('name' => 'partition_id', 'value' => 'isset($data->partition) ? $data->partition->name : $data->partition_id', 'filter' => BProductPartition::listData()),
    array('header' => 'Периодов', 'value' => 'count($data->periods)'),
    array(
      'name' => 'BProduct',
      'header' => 'Товары',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/product/index',
    ),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
)); ?>