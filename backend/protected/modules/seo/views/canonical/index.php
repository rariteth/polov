<?php
/**
 * @var BCanonicalController $this
 * @var BCanonical $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
    array('name' => 'url_mask'),
    array('name' => 'canonical'),
    array('name' => 'regular_expression', 'filter' => [0 => 'Нет', 1 => 'Да'], 'value' => '!$data->regular_expression ? "Нет" : "Да"'),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));