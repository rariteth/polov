<?php
/**
 * @var BProductCountryController $this
 * @var BProductCountry $model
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
    ['name' => 'name'],
    ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алиас фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['name' => 'facetPosition', 'class' => 'OnFlyEditField', 'header' => 'Позиция фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['class' => 'JToggleColumn', 'name' => 'visible'],
    ['class' => 'BButtonColumn'],
  ],
]);