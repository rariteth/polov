<?php
/**
 * @var BProductTypeController $this
 * @var BProductType $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'bitrix_id', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'sync_id', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => ['class' => 'span4']),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    array('name' => 'parent_id', 'value' => '$data->parent ? $data->parent->name : null', 'filter' => $model->getParentListData()),
    array(
      'name' => 'BProductGroup',
      'header' => 'Группы',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/group/productGroup/index',
    ),
    array(
      'name' => 'BProduct',
      'header' => 'Услуги',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/product',
    ),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));