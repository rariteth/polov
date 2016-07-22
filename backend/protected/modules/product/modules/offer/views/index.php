<?php
/**
 * @var BOfferController $this
 * @var BOffer $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();
$columns = array(
  array('name' => 'id', 'class' => 'BPkColumn'),
  array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
  array('name' => 'articul'),
  array('name' => 'name'),
  array('name' => 'sync_id'),
  array('name' => 'productSyncId'),
  array('name' => 'product_id'),
  array('name' => 'price', 'class' => 'OnFlyEditField', 'filter' => false),
  array('name' => 'price_old', 'class' => 'OnFlyEditField', 'filter' => false),
);

foreach($model->getRemainderManager()->getWarehouses() as $key => $warehouse)
{
  $columns[] = array('name' => 'remainderList', 'value' => '$data->getRemainder("'.$warehouse->getId().'")', 'header' => $warehouse->getName(), 'filter' => false);
}

$columns[] = array('class' => 'JToggleColumn', 'name' => 'visible');
$columns[] = array('class' => 'BButtonColumn');


$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => $columns,
));