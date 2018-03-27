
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
    array('name' => 'position', 'class' => 'OnFlyEditField'),
    array('name' => 'name', 'class' => 'OnFlyEditField'),
    array('name' => 'parameter', 'class' => 'OnFlyEditField'),
    array('name' => 'alias', 'class' => 'OnFlyEditField'),
    array('name' => 'field_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$FIELD_TYPES, 'filter' =>  BFacetParameter::$FIELD_TYPES, 'value' => 'Arr::get(BFacetParameter::$FIELD_TYPES, $data->field_type)', 'header' => 'Тип поля'),
    array('name' => 'data_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$DATA_TYPES, 'filter' => BFacetParameter::$DATA_TYPES, 'value' => 'Arr::get(BFacetParameter::$DATA_TYPES, $data->data_type)'),
    array('name' => 'filter_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$FILTER_TYPES, 'filter' => BFacetParameter::$FILTER_TYPES, 'value' => 'Arr::get(BFacetParameter::$FILTER_TYPES, $data->filter_type)'),
    array('name' => 'sorting_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$SORTING_TYPES, 'filter' => BFacetParameter::$SORTING_TYPES, 'value' => 'Arr::get(BFacetParameter::$SORTING_TYPES, $data->sorting_type)'),
    array('name' => 'groups_json', 'value' => '!empty($data->groups_json) ? implode(", ", $data->groups_json) : ""', 'header' => 'Группы', 'htmlOptions' => ['class' => 'span3']),
    array('name' => 'visible',  'class' => 'JToggleColumn'),

    array('class' => 'BButtonColumn'),
  ),
));