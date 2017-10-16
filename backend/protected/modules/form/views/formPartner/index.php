<?php
/**
 * @var BFormPartnerController $this
 * @var BFormPartner $model
 */

Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => [
    'id',
    'email',
    'phone',
    'orgname',
    'name',
    ['class' => 'BButtonColumn'],
  ],
]);