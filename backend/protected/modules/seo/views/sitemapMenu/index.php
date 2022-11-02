<?php
/**
 * @var BSitemapMenuController $this
 * @var BSitemapMenu $model
 * @var BActiveDataProvider $dataProvider
 */
?>
<?php Yii::app()->breadcrumbs->show();
$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id', 'htmlOptions' => ['class' => 'center span1'], 'filter' => false],
    ['name' => 'name'],
    ['name' => 'url'],
    ['class' => 'JToggleColumn', 'name' => 'visible'],
    ['class' => 'BButtonColumn']
  ]
]);