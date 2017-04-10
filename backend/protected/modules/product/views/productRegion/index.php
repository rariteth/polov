<?php
/**
 * @var BProductDistrictController $this
 * @var BProductDistrict $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id', 'class' => 'BPkColumn'],
    ['name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false],
    ['class' => 'BParentSelector'],
    ['name' => 'name'],
    ['class' => 'JToggleColumn', 'name' => 'visible'],
    ['class' => 'BButtonColumn'],
  ],
]);