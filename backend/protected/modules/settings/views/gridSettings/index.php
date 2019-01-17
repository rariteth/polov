<?php
/**
 * @var BGridSettingsController $this
 * @var BGridSettings $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'hidePopupToggleColumns' => false,
  'columns' => array(
    array('class' => 'BPkColumn'),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'htmlOptions' => array('class' => 'span1'), 'header' => 'Позиция', 'filter' => false),
    array('name' => 'header', 'htmlOptions' => array('class' => 'span2')),
    array('name' => 'name', 'class' => 'BEditColumn'),
    array('name' => 'filter', 'class' => 'OnFlyEditField',  'htmlOptions' => array('class' => 'span1 text-sm'), 'dropDown' => BGridSettings::$labels, 'filter' => BGridSettings::$labels),
    array('name' => 'class', 'class' => 'OnFlyEditField', 'dropDown' => ['' => 'не задано'] + $model->getColumnType(), 'filter' => $model->getColumnType()),
    array('class' => 'JToggleColumn', 'name' => 'grid'),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));