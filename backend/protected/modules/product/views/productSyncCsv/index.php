<?php
/* @var BProductSyncCsvController $this */
/* @var BActiveDataProvider $dataProvider */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
    array('name' => 'id'),
    array('name' => 'name'),
    array(
      'name' => 'status',
      'value' => '$data::statusList()[$data->status]'
    ),
    array('class' => 'BButtonColumn'),
  ),
));