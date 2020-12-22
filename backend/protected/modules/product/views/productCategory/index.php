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
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    array('name' => 'country'),
    ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алиас фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['name' => 'facetPosition', 'class' => 'OnFlyEditField', 'header' => 'Позиция фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['name' => 'seoHeader', 'class' => 'OnFlyEditField', 'header' => 'h1', 'htmlOptions' => ['class' => 'span4'], 'filter' => false],
    //array('class' => 'JToggleColumn', 'name' => 'main'),
    array('class' => 'JToggleColumn', 'name' => 'popular'),
    array('class' => 'JToggleColumn', 'name' => 'free_delivery'),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));