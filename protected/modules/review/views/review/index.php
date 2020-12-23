<?php
  /**
  * @var \argilla\modules\review\controllers\BReviewController $this
  * @var \argilla\modules\review\models\BReview $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'author_name'),
      array('name' => 'date',
        'class' => BDatePickerColumn::class,
        'value' => function($data) {return  $data->fDate.' '.$data->fTime;}
        ),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
      array('class' => 'BButtonColumn'),
    ),
  ));