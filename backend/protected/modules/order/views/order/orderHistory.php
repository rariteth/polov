<?php
/* @var $this BOrderController */
/* @var $model BOrder */
?>

<div class="group-view box box-primary">
  <div class="box-header">
    <i class="fa fa-history"></i>
    <h3 class="box-title">История изменения статуса</h3>
    <div class="box-tools pull-right">
      <button type="button" class="btn btn-box-tool" data-widget="collapse">
        <i class="fa fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="box-body">
    <?php $this->widget('BGridView', array(
      'dataProvider' => new CArrayDataProvider($model->history),
      'template'     => "{filters}\n{items}\n{pagesize}\n{pager}\n{scripts}",
      'columns'      => array(
        array('name' => 'id', 'value' => '$row + 1', 'header' => '#', 'htmlOptions' => array('class' => 'span1 center')),
        array('name' => 'user_id', 'value' => '$data->user ? $data->user->username : ""', 'header' => 'Пользователь'),
        array('name' => 'date', 'header' => 'Дата', 'type' => 'datetime'),
        array('name' => 'old_status', 'value' => '$data->old_status ? $data->old_status->name : ""', 'header' => 'Старый статус'),
        array('name' => 'new_status', 'value' => '$data->new_status ? $data->new_status->name : ""', 'header' => 'Новый статус'),
      ),
    ));
    ?>
  </div>
</div>
