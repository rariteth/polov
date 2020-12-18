<?php
  /**
  * @var BQuizFormController $this
  * @var BQuizForm $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'phone'),
      array('name' => 'email'),
      array('name' => 'date', 'class' => 'BDatePickerColumn'),
      array('name' => 'comment'),
      array('class' => 'BButtonColumn'),
    ),
  ));