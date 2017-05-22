<?php
  /**
  * @var BRatingController $this
  * @var BRating $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'sysname'),
      array('name' => 'notice', 'filter' => false),
      array('class' => 'BButtonColumn'),
    ),
  ));