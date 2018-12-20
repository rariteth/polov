<?php
//Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  //'template' => "{filters}\n{buttons}\n{summary}\n{items}\n{pagesize}\n{pager}\n{scripts}",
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
    ['name' => 'source'],
    ['name' => 'source_id'],
    [
      'class' => 'BButtonColumn',
      'template' => '{delete}'
    ],
  ],
]);