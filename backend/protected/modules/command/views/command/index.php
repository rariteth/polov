<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var BCommandController $this
 * @var BCommand $model
 * @var BActiveDataProvider $dataProvider
 */

$this->breadcrumbs[] = 'Комманды';

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id'],
    ['name' => 'name'],
    ['name' => 'handler'],
    ['name' => 'status'],
    ['name' => 'created', 'filter' => false],
    ['name' => 'updated', 'filter' => false],
    ['class' => 'BButtonColumn'],
  ],
]);
