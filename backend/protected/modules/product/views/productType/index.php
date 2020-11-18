<?php
/**
 * @var BProductTypeController $this
 * @var BProductType $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id', 'class' => 'BPkColumn'],
    ['name' => 'sync_id', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => ['class' => 'span4']],
    ['name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false],
    ['name' => 'name'],
    ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алиас фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
    ['name' => 'partition_id', 'header' => 'Основной раздел','filter' => BProductPartition::listData(), 'value' => '$data->getPartition()'],
    ['class' => 'BParentSelector'],
    [
      'name' => 'BProductGroup',
      'header' => 'Группы товаров',
      'class' => 'BPopupColumn',
      'parameters' => ['BProductGroup[type]' => 'product'],
      'iframeAction' => '/product/group/productGroup/index',
    ],
    /*    [
      'name' => 'BTag',
      'header' => 'Теги',
      'class' => 'BPopupColumn',
      'iframeAction' => '/tag/tag/index',
    ],*/
    /*    [
      'name' => 'BProduct',
      'header' => 'Услуги',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/product',
    ],*/
    ['class' => 'JToggleColumn', 'name' => 'visible'],
    ['class' => 'BButtonColumn'],
  ],
]);