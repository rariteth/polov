<?php
/**
 * @var BSimilarController $this
 * @var BSimilar $model
 */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'buttonsTemplate'  => 'index_buttons',
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'name', 'class' => 'BEditColumn'),
    array('class' => 'BButtonColumn'),
  ),
]);