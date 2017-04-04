<?php
/* @var BProductCollectionController $this */
/* @var BActiveDataProvider $dataProvider */
/* @var BProductCollection $model */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'sync_id', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => ['class' => 'span4']),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    array('name' => 'price'),
    array('name' => 'parentId', 'value' => '$data->parent ? $data->parent->name : null', 'filter' => $model->getParentListData()),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));