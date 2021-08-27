<?php
/**
 * @var BMetaMaskController $this
 * @var BMetaMask $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
    array('name' => 'priority', 'class' => 'OnFlyEditField'),
    array('name' => 'notice'),
    array('name' => 'url_mask'),
    array('name' => 'title'),
    array('name' => 'last_modified', 'class' => 'BDateColumn'),
    array('class' => 'JToggleColumn', 'name' => 'always_index'),
    array('class' => 'JToggleColumn', 'name' => 'noindex'),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));