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
  'buttonsTemplate' => '_form_button_create',
  'columns' => [
    [
      'name' => 'BProduct',
      'header' => 'Продукты',
      'class' => 'BPopupColumn',
      'iframeAction' => 'index',
    ],
    [
      'name' => 'BGift',
      'header' => 'Подарки',
      'class' => 'BPopupColumn',
      'iframeAction' => 'index',
    ],
    [
      'name' => 'BNews',
      'header' => 'Обзоры',
      'class' => 'BPopupColumn',
      'iframeAction' => '/news/news/review',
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
      'name' => 'year_association',
      'widget' => 'commonAssociation.components.BCommonAssociationButton',
      'header' => 'Года',
      'class' => 'BPopupColumn',
    ]
  ],
));