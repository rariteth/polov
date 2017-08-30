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
    ['name' => 'id'],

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
      'name' => 'volume_association',
      'widget' => 'commonAssociation.components.BCommonAssociationButton',
      'header' => 'Объемы(привязка)',
      'class' => 'BPopupColumn',
    ],
    [
      'name' => 'year_association',
      'widget' => 'commonAssociation.components.BCommonAssociationButton',
      'header' => 'Года',
      'class' => 'BPopupColumn',
    ],
    [
      'name' => 'volume_id',
      'header' => 'Объем',
      'value' => ' !empty($data->volume) ? $data->volume->name : ""',
      'filter' => BProductVolume::listData()
    ],
  ],
));