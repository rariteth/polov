<?php
/**
 * @var BProductGroupController $this
 * @var BActiveDataProvider $dataProvider
 * @var BProductGroup $model
 */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    array('name' => 'alt_name'),
    array('name' => 'partition_id', 'value' => 'isset($data->partition) ? $data->partition->name : ""', 'filter' => BProductPartition::listData()),
    array('name' => 'section_id', 'value' => 'isset($data->section) ? $data->section->name : ""', 'filter' => BProductSection::listData()),
    array(
      'name' => 'BProduct',
      'header' => 'Продукты (что)',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/product/index',
    ),
    array(
      'name' => 'BProductReverse',
      'header' => 'Продукты (к чему)',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/product/index',
    ),

    array('class' => 'BButtonColumn'),
  ),
));