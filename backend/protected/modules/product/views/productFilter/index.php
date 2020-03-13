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
    array('name' => 'field_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$FIELD_TYPES, 'filter' => BFacetParameter::$FIELD_TYPES, 'value' => 'Arr::get(BFacetParameter::$FIELD_TYPES, $data->field_type)', 'header' => 'Тип поля'),
    array('name' => 'filter_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$FILTER_TYPES, 'filter' => BFacetParameter::$FILTER_TYPES, 'value' => 'Arr::get(BFacetParameter::$FILTER_TYPES, $data->filter_type)'),
    array('name' => 'multiselect', 'class' => 'JToggleColumn'),
    array('name' => 'sorting_type', 'class' => 'OnFlyEditField', 'dropDown' => BFacetParameter::$SORTING_TYPES, 'filter' => BFacetParameter::$SORTING_TYPES, 'value' => 'Arr::get(BFacetParameter::$SORTING_TYPES, $data->sorting_type)'),
    array('name' => 'groups_json', 'value' => '!empty($data->groups_json) ? implode(", ", $data->groups_json) : ""', 'header' => 'Группы', 'htmlOptions' => ['class' => 'span3']),
    array('name' => 'empty_missing', 'class' => 'JToggleColumn', 'header' => 'Пропускать пустые'),
    array('name' => 'collapsed', 'class' => 'JToggleColumn'),
    array('name' => 'visible', 'class' => 'JToggleColumn'),

    [
      'class' => 'BButtonColumn',
      'template' => '{update} {itemEdit} {delete}',
      'buttons' => [
        'itemEdit' => [
          'visible' => function($row, $data) {
            return !in_array($data['filter_type'], ['sorting', 'slider']);
          },
          'label' => '',
          'options' => [
           'class' => 'btn btn-primary btn-flat btn-xs fa fa-indent',
           'title' => 'Редактирование значений фильтров и алиасов',
          ],
          'url' => function($data, $row) {
            return 'productFilter/filterItemsEdit/'.$data['id'];
          },
        ]
      ]
    ],
  ),
));