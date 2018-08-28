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
    array('name' => 'url'),
    array('name' => 'facetAlias', 'class' => 'OnFlyEditField', 'filter' => false, 'header' => 'Алиас фильтра'),
    array('name' => 'dump', 'filter' => [0 => 'Не в наличии', 1 => 'В наличии'], 'value' => function ($model, $index, $column)
    {
        /** @var BDataColumn $column */
        return ($column->filter[$model->dump] ?? reset($column->filter));
    }),
    array('name' => 'delivery_time', 'class' => 'OnFlyEditField', 'filter' => false),
    ['class' => 'BParentSelector'],
    array('class' => 'JToggleColumn', 'name' => 'visible', 'headerHtmlOptions' => []),
    array('class' => 'JToggleColumn', 'name' => 'is_export_yandex', 'headerHtmlOptions' => []),
    array('class' => 'JToggleColumn', 'name' => 'discontinued', 'filter' => false, 'headerHtmlOptions' => []),
    array('class' => 'JToggleColumn', 'name' => 'without_products', 'filter' => false, 'headerHtmlOptions' => []),
    array('class' => 'JToggleColumn', 'name' => 'hide_prices', 'filter' => false, 'headerHtmlOptions' => []),
    array('class' => 'BButtonColumn'),
  ),
));