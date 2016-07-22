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
    array('name' => 'articul'),
    array('name' => 'name'),
    array('name' => 'sync_id'),
    array('name' => 'productSyncId'),
    array('name' => 'product_id'),
    array('name' => 'price', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'price_old', 'class' => 'OnFlyEditField', 'filter' => false),

    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));