<?php
/**
 * @var BProductController $this
 * @var BProduct $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$dumpList = BProductDump::listData();

$this->widget('BProductGridView', [
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'buttonsTemplate' => 'buttons/_form_button_create',
  'columns' => [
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