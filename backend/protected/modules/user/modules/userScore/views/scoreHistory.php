<?php
/**
 * @var FActiveDataProvider $dataProvider
 */
?>

<div class="group-view box box-primary">
  <div class="box-header">
    <i class="fa fa-gift"></i>
    <h3 class="box-title">Операции с баллами</h3>
    <div class="box-tools pull-right">
      <button type="button" class="btn btn-box-tool" data-widget="collapse">
        <i class="fa fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="box-body">
    <?php
      $this->widget('BGridView', [
        'dataProvider' => $dataProvider,
        'template' => "{filters}\n{summary}\n{items}\n{pagesize}\n{pager}\n{scripts}",
        'columns' => [
          ['name' => 'eventName', 'header' => 'Событие'],
          ['name' => 'score', 'header' => 'Баллы'],
          ['name' => 'description', 'header' => 'Описание'],
          ['name' => 'date', 'type' => 'dateTime', 'header' => 'Время операции'],
        ]
      ]);
    ?>
  </div>
</div>

