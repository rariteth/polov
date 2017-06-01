<?php
/**
 * @var BGridView $grid
 */
?>

<?php Yii::app()->breadcrumbs->show();

$grid = $this->widget('BTreeGridView', array(
  'dataProvider' => $dataProvider,
  'columns' => [
    array('name' => 'name', 'type' => 'html', 'header' => 'Заголовок'),
    array('name' => 'typeName', 'filter' => false, 'header' => 'Тип'),
    array('name' => 'sysname'),
    array('name' => 'url'),
    //array('class' => 'JToggleColumn', 'name' => 'visible', 'filter' => false),
    array('class' => 'BTreeButton'),
  ],
  'rowCssClassExpression' => function($row, $data) {
    return $data['cssClass'];
  }
));?>