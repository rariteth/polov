<?php
/**
 * @var BProductPartitionController $this
 * @var BProductPartition $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),

    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'JToggleColumn', 'name' => 'is_export_yandex'),
    array('class' => 'BButtonColumn'),
  ),
));