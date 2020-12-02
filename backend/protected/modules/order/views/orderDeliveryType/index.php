<?php
/**
 * @var BOrderDeliveryTypeController $this
 * @var BOrderDeliveryType $model
 */
Yii::app()->breadcrumbs->show();

$columns = [
  array('name' => 'position', 'header' => 'Позиция', 'htmlOptions' => array('class' => 'span1'), 'class' => 'OnFlyEditField', 'filter' => false),
  array('name' => 'name', 'header' => 'Название', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField', 'filter' => false),
  array('name' => 'minimal_price', 'header' => 'Мин. стоимость заказа', 'class' => 'OnFlyEditField', 'filter' => false),
  array(
    'name' => 'price',
    'header' => 'Стоимость',
    'class' => 'BConditionDataColumn',
    'filter' => false,
    'htmlOptions' => array('class' => 'span2'),
    'columns' => array(
      array('class' => 'BDataColumn', 'value' => '"бесплатно"'),
      array('class' => 'OnFlyEditField'),
    ),
    'condition' => '!empty($data["always_free_delivery"]) ? 0 : 1;'
  ),
  array(
    'name' => 'free_delivery_price_limit',
    'header' => 'Лимит беспл. доставки',
    'class' => 'BConditionDataColumn',
    'filter' => false,
    'htmlOptions' => array('class' => 'span2'),
    'columns' => array(
      array('class' => 'BDataColumn', 'value' => '"любой"'),
      array('class' => 'OnFlyEditField'),
    ),
    'condition' => '!empty($data["always_free_delivery"]) ? 0 : 1;'
  ),
  array(
    'name' => 'always_free_delivery',
    'class' => 'JToggleColumn',
    'filter' => false,
    'header' => 'Всегда беспл. доставка',
  ),
  array('name' => 'visible', 'class' => 'JToggleColumn', 'filter' => CHtml::listData($model->yesNoList(), 'id', 'name')),
  array(
    'class' => 'BButtonColumn',
    'template' => '{update}'
  ),
];

if( env('RETAILCRM_ENABLED') )
{
  Arr::insertAfter($columns, 'reatilcrm_code', [
    'name' => 'retailcrm_code',
    'htmlOptions' => array('class' => 'span2'),
    'filter' => \argilla\ext\retailCrm\components\Dictionaries::getInstance()->getDeliveryListByTemplate(),
    'type' => 'html',
    'value' => 'empty($data->retailcrm_code) ? "" : (isset($this->filter[$data->retailcrm_code]) ? $this->filter[$data->retailcrm_code] : "<span style=\"color:#ff0000\">[{$data->retailcrm_code}] НЕИЗВЕСТНЫЙ КОД</span>")',
  ], 2);
}

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => $columns,
));