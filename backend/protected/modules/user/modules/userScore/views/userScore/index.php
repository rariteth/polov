<?php
  /**
  * @var BUserScoreController $this
  * @var BUserScore $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'user_score_event_id', 'value' => 'isset($data->userScoreEvent) ? $data->userScoreEvent->name : ""', 'filter' => BUserScoreEvent::listData()),
      array('name' => 'user_id', 'value' => 'isset($data->user) ? $data->user->nameAndLogin : ""', 'filter' => CHtml::listData(BFrontendUser::model()->findAll(), 'id', 'nameAndLogin')),
      array('name' => 'score'),
      array('name' => 'description', 'filter' => false),
      array('name' => 'date', 'class' => 'BDatePickerColumn'),
      //array('class' => 'BButtonColumn'),
    ),
  ));