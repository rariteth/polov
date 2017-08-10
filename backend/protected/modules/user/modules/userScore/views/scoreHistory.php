<?php
/**
 * @var FActiveDataProvider $dataProvider
 */
?>
  <ul class="s-breadcrumbs breadcrumb">
    <li class="active">Операции с баллами</li>
  </ul>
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