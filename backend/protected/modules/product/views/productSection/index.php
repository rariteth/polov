<?php
/**
 * @var BProductSectionController $this
 * @var BProductSection $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'sync_id', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => ['class' => 'span4']),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    ['class' => 'BParentSelector'],
    [
      'name' => \argilla\elasticSearch\similar\models\BSimilar::class,
      'header' => 'Похожие',
      'class' => 'BPopupColumn',
      'iframeAction' => '//elasticSearch/similar/index',
    ],
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));