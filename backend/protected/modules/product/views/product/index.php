<?php
/**
 * @var BProductController $this
 * @var BProduct $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$dumpList = BProductDump::listData();

//$this->widget(BProductGridView::class, [
$this->widget(BProductImportGrid::class, [
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'buttonsTemplate' => 'buttons/_form_button_create',
  'columns' => [
    [
      'name' => 'img',
      'class' => 'BImageColumn',
      'htmlOptions' => [
       'style' => 'max-width:60px; max-height:60px; text-align: center'
      ]
    ],
    [
      'name' => 'BProduct',
      'header' => 'Продукты',
      'class' => 'BPopupColumn',
      'iframeAction' => 'index',
    ],
    [
      'name' => 'BFeature',
      'header' => 'Особенности',
      'class' => 'BPopupColumn',
      'iframeAction' => '/product/feature/feature',
    ],
    [
      'name' => 'color',
      'widget' => 'commonAssociation.components.BCommonAssociationButton',
      'header' => 'Цвета',
      'class' => 'BPopupColumn',
    ],
    [
      'name' => 'dump',
      'header' => 'Наличие',
      'filter' => $dumpList,
      'value' => function($data) use ($dumpList) { return $dumpList[$data->dump]; }
    ],
  ],
]);