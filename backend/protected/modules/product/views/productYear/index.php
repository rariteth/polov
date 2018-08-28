<?php
/* @var BProductYearController $this */
/* @var BActiveDataProvider $dataProvider */
/* @var BProductYear $model */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алиас фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['name' => 'facetPosition', 'class' => 'OnFlyEditField', 'header' => 'Позиция фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));