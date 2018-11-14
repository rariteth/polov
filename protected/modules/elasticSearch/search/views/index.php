<?php
/**
 * @var BElasticSearchController $this
 * @var BElasticSearch $model
 */
use argilla\elasticSearch\search\models\BElasticSearch;

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'buttonsTemplate' => 'index_buttons',
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'boost', 'class' => 'OnFlyEditField'),
    array('name' => 'name', 'class' => 'OnFlyEditField'),
    array('name' => 'parameter', 'class' => 'OnFlyEditField'),
    array('name' => 'field_type', 'class' => 'OnFlyEditField', 'dropDown' => BElasticSearch::$FIELD_TYPES, 'filter' =>  BElasticSearch::$FIELD_TYPES, 'value' => 'Arr::get(BElasticSearch::$FIELD_TYPES, $data->field_type)', 'header' => 'Тип поля'),
//    array('name' => 'data_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$DATA_TYPES, 'filter' => BFacetParameter::$DATA_TYPES, 'value' => 'Arr::get(BFacetParameter::$DATA_TYPES, $data->data_type)'),
    array('name' => 'visible',  'class' => 'JToggleColumn'),

    array('class' => 'BButtonColumn'),
  ),
));