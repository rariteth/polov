<?php
  /**
  * @var \argilla\modules\remainder\controllers\BWarehouseController $this
  * @var \argilla\modules\remainder\models\BWarehouse $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
      array('name' => 'sync_id'),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'name_site'),
      array('name' => 'address'),
      array('name' => 'show_for_user', 'value' => '$data->show_for_user ? "Да" : "Нет"', 'filter' => false),
      array('class' => 'BButtonColumn'),
    ),
  ));