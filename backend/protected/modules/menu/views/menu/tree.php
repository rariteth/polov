<?php
/**
 * @var BGridView $grid
 */
?>

<?php Yii::app()->breadcrumbs->show();

$grid = $this->widget('BTreeGridView', [
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'name', 'type' => 'html', 'header' => 'Заголовок'],
    [
      'name' => 'position',
      'class' => 'BConditionDataColumn',
      'htmlOptions' => ['class' => 'span2'],
      'header' => 'Позиция',
      'columns' => [
        ['class' => 'BDataColumn', 'value' => ''],
        ['class' => 'OnFlyEditField', 'gridUpdate' => true]
      ],
      'condition' => '$data["parentTree"] === 0 ? 0 : 1'
    ],
    ['name' => 'typeName', 'filter' => false, 'header' => 'Тип'],
    ['name' => 'sysname'],
    ['name' => 'url'],
    [
      'name' => 'css_class',
      'class' => 'BConditionDataColumn',
      'htmlOptions' => ['class' => 'span3'],
      'columns' => [
        ['class' => 'BDataColumn', 'value' => ''],
        ['class' => 'OnFlyEditField']
      ],
      'condition' => '$data["parentTree"] === 0 ? 0 : 1'
    ],
    //['class' => 'JToggleColumn', 'name' => 'visible', 'filter' => false],
    ['class' => 'BTreeButton'],
  ],
  'rowCssClassExpression' => function($row, $data) {
    return $data['cssClass'];
  }
]);?>