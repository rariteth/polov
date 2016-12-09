<?php
/* @var BProductCategoryController $this */
/* @var BActiveDataProvider $dataProvider */
/* @var BProductCategory $model */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'name'),

    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'position_bikes', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'position_equipment', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'position_repair_parts', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'position_accessories', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'position_cardio', 'class' => 'OnFlyEditField', 'filter' => false),

    array('class' => 'JToggleColumn', 'name' => 'main'),
    array('class' => 'JToggleColumn', 'name' => 'popular'),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));