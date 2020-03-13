<?php
/**
 * @var CArrayDataProvider $dataProvider
 * @var BDataColumn[] $structureColumns
 * @var \argilla\modules\menuAssignment\models\Menu $model
 */
$columns = [
  ['name' => 'id', 'class' => 'BPkColumn'],
];
$columns = array_merge($structureColumns);
$columns[] = ['name' => 'name'];
$columns[] = ['name' => 'description'];
$columns[] = [ 'header' => 'ко-во элементов', 'value' => function($data){return count($data->json_data); }];
$columns[] = ['class' => 'BButtonColumn'];
?>
<?php
$this->widget('BGridView', [
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'columns' => $columns
]);