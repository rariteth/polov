<?php
/**
 * @var BPromoCodeRequestController $this
 * @var BPromoCodeRequest $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
    array('name' => 'name', 'htmlOptions' => array()),
    array('name' => 'phone', 'htmlOptions' => array()),
    array('name' => 'email', 'htmlOptions' => array()),
    array('name' => 'content','htmlOptions' => array(), 'filter' => false),
    array('class' => 'BButtonColumn'),
  ),
));