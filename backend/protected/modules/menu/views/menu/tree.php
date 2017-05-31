<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'columns' => array(
    //array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'name'),
    //array('name' => 'sysname'),
    //array('name' => 'url'),

    //array('class' => 'JToggleColumn', 'name' => 'visible', 'filter' => false),
    //array('class' => 'BButtonColumn'),
  ),
));?>

<table class="tree">
  <tr class="treegrid-1">
    <td>Root node</td><td>Additional info</td>
  </tr>
  <tr class="treegrid-2 treegrid-parent-1">
    <td>Node 1-1</td><td>Additional info</td>
  </tr>
  <tr class="treegrid-3 treegrid-parent-1">
    <td>Node 1-2</td><td>Additional info</td>
  </tr>
  <tr class="treegrid-4 treegrid-parent-3">
    <td>Node 1-2-1</td><td>Additional info</td>
  </tr>
</table>

<link rel="stylesheet" href="/backend/css/jquery.treegrid.css">

<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', function() {
    $('.tree').treegrid();
  });
</script>
