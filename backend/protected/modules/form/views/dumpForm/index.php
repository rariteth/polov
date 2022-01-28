<?php
  /**
  * @var BQuestionFormController $this
  * @var BQuestionForm $model
  */
  Yii::app()->breadcrumbs->show();

  $this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $model->search(),
  'columns' => array(
      array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
      array('name' => 'date', 'class' => 'BDatePickerColumn'),
      array('name' => 'name', 'htmlOptions' => array('class' => 'span6'), 'class' => 'OnFlyEditField'),
      array('name' => 'phone'),
      array('name' => 'count'),
      array('name' => 'delivery_date', 'filter' =>false),
      //array('name' => 'email'),
      //array('name' => 'category'),
      //array('name' => 'question'),
      [
        'class' => 'CLinkColumn',
        'linkHtmlOptions' => ['target' => '_blank'],
        'urlExpression' => '$data->getProductUrl()',
        'labelExpression' => '"Товар"'
      ],
      array('class' => 'JToggleColumn', 'name' => 'viewed'),
      array('class' => 'BButtonColumn'),
    ),
  ));