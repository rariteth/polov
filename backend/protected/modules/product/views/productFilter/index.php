
<?php
/**
 * @var BProductFilterController $this
 * @var BActiveDataProvider $dataProvider
 */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'buttonsTemplate' => 'index_buttons',
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'name', 'class' => 'OnFlyEditField'),
    array('name' => 'parameter', 'class' => 'OnFlyEditField'),
    array('name' => 'alias', 'class' => 'OnFlyEditField'),
    array('name' => 'fieldType', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$FIELD_TYPES, 'filter' =>  BFacetParameter::$FIELD_TYPES , 'header' => 'Тип поля'),
    array('name' => 'dataType', 'class' => 'OnFlyEditField',  'dropDown' => BFacetParameter::$DATA_TYPES, 'filter' => BFacetParameter::$DATA_TYPES),
    array('name' => 'filterType', 'class' => 'OnFlyEditField',  'dropDown' => BFacetParameter::$FILTER_TYPES, 'filter' => BFacetParameter::$FILTER_TYPES),
    array('name' => 'visible',  'class' => 'JToggleColumn'),

    array('class' => 'BButtonColumn'),
  ),
));