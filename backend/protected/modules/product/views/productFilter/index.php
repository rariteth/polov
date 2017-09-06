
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
    array('name' => 'name', 'class' => 'BEditColumn'),
    array('name' => 'parameter'),
    array('name' => 'alias', 'class' => 'BEditColumn'),
    array('name' => 'fieldType', 'filter' =>  BFacetParameter::$FIELD_TYPES , 'header' => 'Тип поля'),
    array('name' => 'dataType', 'filter' => BFacetParameter::$DATA_TYPES),
    array('name' => 'filterType', 'filter' => BFacetParameter::$DATA_TYPES),
    array('name' => 'visible'),

    array('class' => 'BButtonColumn'),
  ),
));