<?php
/**
 * @var BBlogPostController $this
 * @var BBlogPost $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'date', 'class' => 'BDatePickerColumn'),

    array(
      'header' => 'Раздел',
      'value' => '$data->section->name',
      'name' => 'section_id',
      'filter' => CHtml::listData(BBlogSection::model()->findAll(), 'id', 'name')
    ),

    array('name' => 'name', 'htmlOptions' => array('class' => 'span3')),
    array('name' => 'notice', 'type' => 'html', 'htmlOptions' => array('class' => 'span4'), 'filter' => false),

    array('class' => 'JToggleColumn', 'name' => 'main'),
    array(
      'name' => 'visible',
      'class' => 'OnFlyEditField',
      'dropDown' => BBlogPost::listStatus(),
      'value' => 'BBlogPost::listStatus()[$data->visible]',
      'filter' => BBlogPost::listStatus(),
    ),
    array('class' => 'BButtonColumn'),
  ),
));