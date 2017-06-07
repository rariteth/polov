<?php
/**
 * @var BBlogAuthorController $this
 * @var BBlogAuthor $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id', 'class' => 'BPkColumn'],
    ['name' => 'name', 'htmlOptions' => ['class' => 'span3']],
    ['class' => 'JToggleColumn', 'name' => 'visible'],
    ['class' => 'BButtonColumn'],
  ],
]);