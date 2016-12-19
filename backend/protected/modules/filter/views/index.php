<?php
Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $model->search(),
  'buttonsTemplate' => 'index_buttons',
  'columns' => [
    [
      'name' => 'id',
      'class' => 'BPkColumn',
      'htmlOptions' => ['class' => 'center span1'],
      'filter' => false
    ],
    ['name' => 'description'],
    [
      'class' => 'BButtonColumn',
      'template' => '{delete}'
    ],
  ],
]);