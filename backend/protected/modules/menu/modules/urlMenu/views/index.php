<?php
/**
 * @var BUrlMenuController $this
 * @var BUrlMenu $model
 * @var BActiveDataProvider $dataProvider
 */
?>
<?php Yii::app()->breadcrumbs->show();
$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id', 'htmlOptions' => ['class' => 'center span1'], 'filter' => false],
    ['name' => 'pattern'],
    ['name' => 'name'],
    ['name' => 'location', 'filter' => BUrlMenu::$location, 'value' => function($data) {
      return Arr::get(BUrlMenu::$location, $data['location']);
    }],
    ['name' => 'regular_expression', 'filter' => [0 => 'Нет', 1 => 'Да'], 'value' => '!$data->regular_expression ? "Нет" : "Да"'],
    ['class' => 'JToggleColumn', 'name' => 'visible'],
    ['class' => 'BButtonColumn']
  ]
]);