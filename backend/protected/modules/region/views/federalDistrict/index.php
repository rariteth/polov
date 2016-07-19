<?php
/* @var $this FederalDistrictController */
/* @var $dataProvider CActiveDataProvider */

Yii::app()->breadcrumbs->show();
?>

<?php $this->widget('BGridView', array(
  'dataProvider'    => $dataProvider,
  'buttonsTemplate' => '',
  'columns'         => array(
    array('name' => 'name'),
    array('class' => 'BButtonUpdateColumn'),
  ),
)); ?>