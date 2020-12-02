<?php
/**
 * @var BProductUnitController $this
 * @var BUnit $model
 * @var BActiveDataProvider $dataProvider
 */
use \argilla\ext\retailCrm\components\RetailCrmHelper;
use \argilla\ext\retailCrm\components\Dictionaries;
?>

<?php Yii::app()->breadcrumbs->show();

$columns = [
  ['name' => 'id', 'class' => 'BPkColumn'],
  ['name' => 'name'],
  ['class' => 'BButtonColumn'],
];

RetailCrmHelper::getInstance()->mergeGridColumn($columns, 1, Dictionaries::getInstance()->getUnitListByTemplate());

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => $columns,
]);