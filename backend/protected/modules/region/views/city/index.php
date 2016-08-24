<?php
/* @var $this CityController */
/* @var $dataProvider CActiveDataProvider */

Yii::app()->breadcrumbs->show();
?>

<?php $this->widget('BGridView', array(
  'dataProvider' => $dataProvider,
  'buttonsTemplate' => '',
  'columns' => array(
    array('name' => 'name', 'class' => 'OnFlyEditField'),
    array('class' => 'BButtonUpdateColumn'),
  ),
)); ?>