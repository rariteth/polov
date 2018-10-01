<?php
/**
 * @var BProductController $this
 * @var BProduct $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BCustomColumnsGridView', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'buttonsTemplate' => 'buttons/_form_button_create',
  'columns' => [
    [
      'name' => 'url',
      'value' => function($model){return $model->getUrl().'/';},
    ],
    [
      'name' => 'BProduct',
      'header' => 'Пирвязанные товары',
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
      'name' => 'companion',
      'widget' => 'commonAssociation.components.BCommonAssociationButton',
      'header' => 'Компаньоны',
      'class' => 'BPopupColumn',
    ],
  ],
));