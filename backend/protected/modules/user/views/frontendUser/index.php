<?php
/* @var $this UserController */
/* @var $dataProvider BActiveDataProvider */
/* @var $model BActiveRecord */
/* @var $searchDataProvider BActiveDataProvider */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => isset($searchDataProvider) ? $searchDataProvider : $model->search(),
  'columns'      => array(
    array('name' => 'id', 'class' => 'BPkColumn', 'ajaxUrl' => false, 'associationClass' => 'BUserAssociation'),
    array('name' => 'date_create', 'type' => 'datetime', 'value' => 'strtotime($data->date_create)', 'filter' => false),
    array('name' => 'login'),
    array('name' => 'fullName', 'value' => '$data->getFullName()', 'header' => 'Имя'),
    array('name' => 'email'),
    array('name' => 'userPhone', 'value' => '$data->profile ? $data->profile->phone : ""'),
    array('name' => 'ordersUrl', 'type' => 'html', 'filter' => false),
    array('name' => 'discount'),
    array('name' => 'minishop_operator', 'class' => 'JToggleColumn'),
    //array('name' => 'minishop_operator', 'class' => 'JToggleColumn'),
    array('name' => 'callcenter_operator', 'class' => 'JToggleColumn'),
    //array('name' => 'callcenter_operator_id', 'class' => 'OnFlyEditField'),
    ['name' => 'score', 'type' => 'html', 'header' => 'Баллы', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['name' => 'burnOffDate',  'header' => 'Срок сгорания', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonUpdateColumn'),
  ),
));