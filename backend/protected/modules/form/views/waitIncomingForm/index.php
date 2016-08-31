<?php
  /**
  * @var BWaitIncomingFormController $this
  * @var BWaitIncomingForm $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'date', 'class' => 'BDatePickerColumn'),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'email'),
      array('name' => 'product_name'),
      array('name' => 'result'),
      array('class' => 'BButtonColumn'),
    ),
  ));