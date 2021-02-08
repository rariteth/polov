<?php
  /**
  * @var \argilla\modules\quiz\controllers\BQuizController $this
  * @var \argilla\modules\quiz\models\BQuiz $model
  */

Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'description', 'filter' => false),
      array('class' => JToggleColumn::class, 'name' => 'active'),
      array('class' => 'BButtonColumn'),
    ),
  ));