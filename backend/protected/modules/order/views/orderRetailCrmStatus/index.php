<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'dataProvider' => $dataProvider,
  'buttonsTemplate' => '',
  'columns' => [
    ['name' => 'name', 'header' => 'Название'],
    ['name' => 'code', 'header' => 'Символьный код'],
    [
      'name' => 'order_status_id',
      'class' => 'OnFlyEditField',
      'dropDown' => Arr::mergeAssoc(
        [null => 'Нет соответствия'],
        BOrderStatus::model()->listData(
          'id',
          'name',
          new CDbCriteria(['order' => 'id'])
        )
      ),
      'header' => 'Статус на сайте'
    ],
  ],
]);