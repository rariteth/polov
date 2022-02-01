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
  array('name' => 'name', 'hideColumn' => true),
  array('name' => 'header', 'class' => 'BEditColumn', 'filter' => false),
  array('name' => 'sync_id'),
  array('name' => 'productSyncId'),
  array('name' => 'product_id', 'hideColumn' => true),
  array(
    'class' => 'CLinkColumn',
    'labelExpression' => '$data->product_id',
    'header' => 'Id продукта',
    'urlExpression' => '"/backend/product/product/update/".$data->product_id',
    'linkHtmlOptions' => array('target' => '__blank')
  ),

  array(
    'name' => 'price',
    'header' => 'Цена (руб)',
    'value' => 'PriceHelper::isNotEmpty($data->price) ? $data->price." (".$data->discount_percent."%)" : ""',
    'htmlOptions' => array('class' => 'span3'),
    'class' => 'BConditionDataColumn',
    'columns' => array(
      array('class' => 'BDataColumn'),
      array('class' => 'OnFlyEditField', 'gridUpdate' => true),
    ),
    'condition' => '$data->hasDiscount() ? 0 : 1;'
  ),
  array(
    'name' => 'price_old',
    'header' => 'Старая цена (руб)',
    'value' => 'PriceHelper::isNotEmpty($data->price_old) ? $data->price_old : ""',
    'filter' => false,
    'htmlOptions' => array('class' => 'span3'),
    'class' => 'BConditionDataColumn',
    'columns' => array(
      array('class' => 'BDataColumn'),
      array('class' => 'OnFlyEditField', 'gridUpdate' => true),
    ),
    'condition' => '$data->hasDiscount() ? 0 : 1;'
  ),
  //array('name' => 'price', 'class' => 'OnFlyEditField', 'filter' => false),
  //array('name' => 'price_old', 'class' => 'OnFlyEditField', 'filter' => false),
  array(
    'name' => 'dump',
    'header' => 'Наличие',
    'value' => 'Arr::get(BProductDump::listData(), $data->dump, "")',
    'filter' => BProductDump::listData()
  ),
  array('name' => 'availability_count', 'class' => 'OnFlyEditField', 'filter' => false),
);

if( $model->asa('remainderBehavior') )
{
  foreach($model->getRemainderManager()->getWarehouses() as $key => $warehouse)
  {
    $columns[] = array('name' => 'remainderList', 'value' => '$data->getRemainder("'.$warehouse->getId().'")', 'header' => $warehouse->name, 'filter' => false);
  }
}

$columns[] = array('class' => 'JToggleColumn', 'name' => 'visible');
$columns[] = array('class' => 'BButtonColumn');


$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => $columns,
  'buttonsTemplate' => null
));